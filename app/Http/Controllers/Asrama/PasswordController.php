<?php

namespace App\Http\Controllers\Asrama;

use App\Http\Controllers\Controller;
use App\Http\Requests\Asrama\ForgotPasswordRequest;
use App\Http\Requests\Asrama\UpdatePasswordRequest;
use App\Models\PasswordResetRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PasswordController extends Controller
{
    public function edit(): View
    {
        return view('asrama.auth.password');
    }

    public function update(UpdatePasswordRequest $request): RedirectResponse
    {
        $user = $request->user();
        $newPassword = $request->validated('password');

        DB::transaction(function () use ($user, $newPassword): void {
            $user->update([
                'password' => $newPassword,
            ]);

            if ($user->spv) {
                $user->spv->update([
                    'password' => $newPassword,
                ]);
            }

            PasswordResetRequest::pending()
                ->where('user_id', $user->id)
                ->update([
                    'status' => 'selesai',
                    'handled_by' => $user->id,
                    'handled_at' => now(),
                ]);
        });

        Auth::guard('web')->login($user);

        return back()->with('toast', 'Kata sandi berhasil diperbarui.');
    }

    public function requestReset(ForgotPasswordRequest $request): RedirectResponse
    {
        $username = trim((string) $request->validated('forgot_username'));
        $note = trim((string) ($request->validated('note') ?? '')) ?: null;

        $user = User::where('username', $username)
            ->where('role', 'penghuni')
            ->where('is_active', true)
            ->first();

        if ($user) {
            $resetRequest = PasswordResetRequest::updateOrCreate(
                ['user_id' => $user->id, 'status' => 'pending'],
                ['note' => $note]
            );
            $resetRequest->touch();
        }

        return redirect()->route('login')
            ->with('toast', 'Permintaan reset kata sandi telah dikirim ke SPV. Silakan hubungi SPV asrama untuk menerima kata sandi baru.');
    }
}
