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
        Schema::table('duty_schedules', function (Blueprint $table): void {
            $table->string('report_note', 255)->nullable()->after('completed_at');
            $table->string('verification_status', 20)->nullable()->after('report_note');
            $table->foreignId('verified_by')->nullable()->after('verification_status')->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable()->after('verified_by');
            $table->string('verification_note', 255)->nullable()->after('verified_at');

            $table->index(['verification_status', 'duty_date']);
        });

        DB::table('duty_schedules')
            ->where('status', 'selesai')
            ->whereNull('verification_status')
            ->update(['verification_status' => 'menunggu']);

        $habits = DB::table('habits')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'sort_order']);

        foreach ($habits as $index => $habit) {
            $order = $index + 1;
            if ((int) $habit->sort_order !== $order) {
                DB::table('habits')->where('id', $habit->id)->update(['sort_order' => $order]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('duty_schedules', function (Blueprint $table): void {
            $table->dropIndex(['verification_status', 'duty_date']);
            $table->dropConstrainedForeignId('verified_by');
            $table->dropColumn([
                'report_note',
                'verification_status',
                'verified_at',
                'verification_note',
            ]);
        });
    }
};
