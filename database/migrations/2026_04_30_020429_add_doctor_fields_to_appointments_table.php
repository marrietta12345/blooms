<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            if (!Schema::hasColumn('appointments', 'completed_at')) {
                $table->timestamp('completed_at')->nullable();
            }
            if (!Schema::hasColumn('appointments', 'follow_up_date')) {
                $table->date('follow_up_date')->nullable();
            }
            if (!Schema::hasColumn('appointments', 'consultation_fee')) {
                $table->decimal('consultation_fee', 10, 2)->nullable();
            }
            if (!Schema::hasColumn('appointments', 'buffer_time')) {
                $table->integer('buffer_time')->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['completed_at', 'follow_up_date', 'consultation_fee', 'buffer_time']);
        });
    }
};