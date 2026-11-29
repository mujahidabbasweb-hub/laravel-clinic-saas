<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('doctor_profiles', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->string('specialization', 120)->nullable()->index();
            $t->string('qualification', 200)->nullable();
            $t->unsignedTinyInteger('experience_years')->nullable();
            $t->decimal('consultation_fee', 10, 2)->nullable();
            $t->string('clinic_name', 150)->nullable();
            $t->string('clinic_address', 255)->nullable();
            $t->string('city', 80)->nullable()->index();
            $t->string('area', 80)->nullable()->index();
            $t->text('bio')->nullable();
            $t->boolean('is_complete')->default(false)->index();
            $t->timestamps();
        });

        Schema::create('doctor_diseases', function (Blueprint $t) {
            $t->id();
            $t->foreignId('doctor_profile_id')->constrained()->cascadeOnDelete();
            $t->string('name', 80);
            $t->timestamps();
            $t->unique(['doctor_profile_id', 'name']);
            $t->index('name');
        });

        Schema::create('doctor_schedules', function (Blueprint $t) {
            $t->id();
            $t->foreignId('doctor_profile_id')->constrained()->cascadeOnDelete();
            $t->unsignedTinyInteger('day_of_week'); // 0 = Sunday ... 6 = Saturday (Carbon::dayOfWeek)
            $t->time('start_time');
            $t->time('end_time');
            $t->unsignedTinyInteger('slot_minutes')->default(20);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->index(['doctor_profile_id', 'day_of_week']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctor_schedules');
        Schema::dropIfExists('doctor_diseases');
        Schema::dropIfExists('doctor_profiles');
    }
};
