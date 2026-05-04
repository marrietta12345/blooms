<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('baby_profile_id')->nullable()->constrained()->onDelete('set null');
            $table->string('baby_name');
            $table->integer('baby_age_months');
            $table->date('appointment_date');
            $table->time('appointment_time');
            $table->string('doctor_name');
            $table->enum('appointment_type', [
                'checkup', 'vaccination', 'growth_monitoring', 'sick_visit', 'consultation'
            ]);
            $table->text('notes')->nullable();
            $table->enum('status', ['scheduled', 'completed', 'cancelled'])->default('scheduled');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};