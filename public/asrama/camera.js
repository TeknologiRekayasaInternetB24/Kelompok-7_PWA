/* MyAsrama: bukti piket hanya dari kamera langsung (getUserMedia). Tanpa input file / galeri. */
(function () {
  const root = document.getElementById('cam-root');
  if (!root) return;
  const $ = (id) => document.getElementById(id);
  const video = $('cam-video'), msg = $('cam-msg'), openBtn = $('cam-open'), shutter = $('cam-shutter');
  const prev = $('cam-preview'), prevImg = $('cam-preview-img'), thumbs = $('cam-thumbs'), count = $('cam-count');
  const sendBtn = $('cam-send'), errBox = $('cam-error');
  const MAX = 4, MIN = 2;
  let stream = null, pending = null; const photos = [];

  function showError(t) { errBox.textContent = t; errBox.classList.toggle('hidden', !t); }

  function wibStamp() {
    const f = new Intl.DateTimeFormat('id-ID', { timeZone: 'Asia/Jakarta', day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false });
    return f.format(new Date()).replace(/\./g, ':').replace(',', '') + ' WIB';
  }

  async function openCamera() {
    showError('');
    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
      msg.innerHTML = '<span class="material-symbols-outlined text-[40px]">no_photography</span><p>Kamera tidak tersedia. Buka lewat HTTPS atau localhost dan gunakan perangkat yang memiliki kamera.</p>';
      return;
    }
    try {
      stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: { ideal: 'environment' }, width: { ideal: 1920 }, height: { ideal: 1080 } }, audio: false });
      video.srcObject = stream; video.classList.remove('hidden'); msg.classList.add('hidden');
      await video.play(); shutter.disabled = photos.length >= MAX; openBtn.textContent = 'Kamera aktif';
    } catch (e) {
      const denied = e && (e.name === 'NotAllowedError' || e.name === 'SecurityError');
      msg.classList.remove('hidden'); video.classList.add('hidden');
      msg.innerHTML = '<span class="material-symbols-outlined text-[40px]">no_photography</span><p>' + (denied
        ? 'Izin kamera ditolak. Aktifkan izin kamera untuk situs ini di pengaturan browser (ikon gembok di address bar), lalu tekan Buka Kamera lagi.'
        : 'Kamera tidak ditemukan atau sedang dipakai aplikasi lain. Pastikan perangkat memiliki kamera.') + '</p>';
    }
  }

  function capture() {
    if (!video.videoWidth) return;
    const scale = Math.min(1, 1280 / Math.max(video.videoWidth, video.videoHeight));
    const w = Math.round(video.videoWidth * scale), h = Math.round(video.videoHeight * scale);
    const c = document.createElement('canvas'); c.width = w; c.height = h;
    const ctx = c.getContext('2d'); ctx.drawImage(video, 0, 0, w, h);
    const fs = Math.max(14, Math.round(w / 32)), pad = Math.round(fs * 0.6);
    const lines = [wibStamp(), root.dataset.name, 'Area: ' + root.dataset.area];
    ctx.font = '600 ' + fs + 'px Inter, Arial, sans-serif'; ctx.textBaseline = 'top';
    const bh = lines.length * (fs + 4) + pad * 2;
    ctx.fillStyle = 'rgba(15,61,58,0.72)'; ctx.fillRect(0, h - bh, w, bh);
    ctx.fillStyle = '#fff';
    lines.forEach((l, i) => ctx.fillText(l, pad, h - bh + pad + i * (fs + 4)));
    c.toBlob((blob) => {
      pending = blob; prevImg.src = URL.createObjectURL(blob); prev.classList.remove('hidden'); shutter.disabled = true;
    }, 'image/jpeg', 0.7);
  }

  function render() {
    count.textContent = photos.length; thumbs.innerHTML = '';
    photos.forEach((p, i) => {
      const d = document.createElement('div'); d.className = 'relative aspect-square';
      d.innerHTML = '<img class="w-full h-full object-cover rounded-lg" alt="Foto ' + (i + 1) + '"><button type="button" aria-label="Hapus foto ' + (i + 1) + '" class="absolute -top-1 -right-1 w-7 h-7 rounded-full bg-clay text-white text-xs">✕</button>';
      d.querySelector('img').src = p.url;
      d.querySelector('button').onclick = () => { URL.revokeObjectURL(p.url); photos.splice(i, 1); render(); shutter.disabled = !stream || photos.length >= MAX; };
      thumbs.appendChild(d);
    });
    sendBtn.disabled = photos.length < MIN;
  }

  function closePreview() { prev.classList.add('hidden'); pending = null; shutter.disabled = !stream || photos.length >= MAX; }

  async function send() {
    showError(''); sendBtn.disabled = true; const label = sendBtn.innerHTML;
    sendBtn.innerHTML = '<span class="material-symbols-outlined animate-spin">progress_activity</span> Mengirim...';
    const csrf = document.querySelector('meta[name=csrf-token]').content;
    const H = { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' };
    try {
      const tr = await fetch(root.dataset.tokenUrl, { method: 'POST', headers: { ...H, 'Content-Type': 'application/json' }, body: JSON.stringify({ count: photos.length }), credentials: 'same-origin' });
      const tj = await tr.json(); if (!tr.ok) throw new Error(tj.message || 'Gagal memulai pengiriman.');
      const fd = new FormData();
      photos.forEach((p, i) => { fd.append('photos[]', p.blob, 'bukti-' + i + '.jpg'); fd.append('tokens[]', tj.tokens[i]); });
      fd.append('captured_at', new Date().toISOString());
      const noteEl = $('cam-note');
      if (noteEl && noteEl.value.trim() !== '') fd.append('note', noteEl.value.trim());
      const r = await fetch(root.dataset.storeUrl, { method: 'POST', headers: H, body: fd, credentials: 'same-origin' });
      const j = await r.json().catch(() => ({}));
      if (!r.ok) throw new Error(j.message || (j.errors ? Object.values(j.errors).flat()[0] : 'Gagal mengirim bukti.'));
      if (stream) stream.getTracks().forEach((t) => t.stop());
      window.location.href = j.redirect || window.location.href;
    } catch (e) { showError(e.message); sendBtn.innerHTML = label; sendBtn.disabled = photos.length < MIN; }
  }

  openBtn.onclick = openCamera; shutter.onclick = capture;
  $('cam-retake').onclick = closePreview;
  $('cam-use').onclick = () => { if (pending) { photos.push({ blob: pending, url: URL.createObjectURL(pending) }); } closePreview(); render(); };
  sendBtn.onclick = send;
  window.addEventListener('pagehide', () => { if (stream) stream.getTracks().forEach((t) => t.stop()); });
})();
