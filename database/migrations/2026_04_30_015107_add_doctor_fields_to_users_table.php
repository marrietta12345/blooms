<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'specialization')) {
                $table->string('specialization')->nullable()->after('role');
            }
            if (!Schema::hasColumn('users', 'license_number')) {
                $table->string('license_number')->nullable()->after('specialization');
            }
            if (!Schema::hasColumn('users', 'years_of_experience')) {
                $table->integer('years_of_experience')->nullable()->after('license_number');
            }
            if (!Schema::hasColumn('users', 'consultation_fee')) {
                $table->decimal('consultation_fee', 10, 2)->nullable()->after('years_of_experience');
            }
            if (!Schema::hasColumn('users', 'available_from')) {
                $table->time('available_from')->nullable()->after('consultation_fee');
            }
            if (!Schema::hasColumn('users', 'available_to')) {
                $table->time('available_to')->nullable()->after('available_from');
            }
            if (!Schema::hasColumn('users', 'bio')) {
                $table->text('bio')->nullable()->after('available_to');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'specialization', 
                'license_number', 
                'years_of_experience',
                'consultation_fee',
                'available_from',
                'available_to',
                'bio'
            ]);
        });
    }
};