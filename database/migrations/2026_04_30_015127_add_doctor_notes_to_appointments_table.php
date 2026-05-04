<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            if (!Schema::hasColumn('appointments', 'doctor_notes')) {
                $table->text('doctor_notes')->nullable()->after('notes');
            }
            if (!Schema::hasColumn('appointments', 'prescription')) {
                $table->text('prescription')->nullable()->after('doctor_notes');
            }
            if (!Schema::hasColumn('appointments', 'diagnosis')) {
                $table->string('diagnosis')->nullable()->after('prescription');
            }
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['doctor_notes', 'prescription', 'diagnosis']);
        });
    }
};