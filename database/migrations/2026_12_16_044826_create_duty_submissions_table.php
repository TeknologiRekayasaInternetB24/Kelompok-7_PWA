<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('duty_submissions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('duty_schedule_id')->constrained('duty_schedules')->cascadeOnDelete();
            $table->unsignedSmallInteger('attempt')->default(1);
            $table->timestamp('submitted_at')->nullable();
            $table->string('report_note', 255)->nullable();
            $table->string('verification_status', 20)->default('menunggu');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->string('verification_note', 255)->nullable();
            $table->timestamps();

            $table->unique(['duty_schedule_id', 'attempt']);
            $table->index(['verification_status', 'submitted_at']);
        });

        Schema::table('photos', function (Blueprint $table): void {
            $table->foreignId('duty_submission_id')
                ->nullable()
                ->after('photoable_id')
                ->constrained('duty_submissions')
                ->nullOnDelete();
        });

        $existingSchedules = DB::table('duty_schedules')
            ->where(function ($q): void {
                $q->where('status', 'selesai')
                    ->orWhereNotNull('verification_status');
            })
            ->get();

        foreach ($existingSchedules as $schedule) {
            $now = now();
            $submissionId = DB::table('duty_submissions')->insertGetId([
                'duty_schedule_id' => $schedule->id,
                'attempt' => 1,
                'submitted_at' => $schedule->completed_at ?? $schedule->updated_at ?? $now,
                'report_note' => $schedule->report_note,
                'verification_status' => $schedule->verification_status ?? 'menunggu',
                'verified_by' => $schedule->verified_by,
                'verified_at' => $schedule->verified_at,
                'verification_note' => $schedule->verification_note,
                'created_at' => $schedule->completed_at ?? $schedule->created_at ?? $now,
                'updated_at' => $schedule->updated_at ?? $now,
            ]);

            DB::table('photos')
                ->where('photoable_type', 'App\\Models\\DutySchedule')
                ->where('photoable_id', $schedule->id)
                ->whereNull('duty_submission_id')
                ->update(['duty_submission_id' => $submissionId]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('photos', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('duty_submission_id');
        });

        Schema::dropIfExists('duty_submissions');
    }
};
