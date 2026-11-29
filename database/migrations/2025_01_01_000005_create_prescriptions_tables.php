<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('prescriptions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('appointment_id')->unique()->constrained()->cascadeOnDelete();
            $t->foreignId('doctor_id')->constrained('users')->restrictOnDelete();
            $t->foreignId('patient_id')->constrained('users')->restrictOnDelete();
            $t->string('diagnosis', 500);
            $t->text('advice')->nullable();
            $t->date('follow_up_date')->nullable();
            $t->timestamps();
            $t->index(['doctor_id', 'patient_id']);
        });

        Schema::create('prescription_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('prescription_id')->constrained()->cascadeOnDelete();
            $t->string('medicine', 120);
            $t->string('dosage', 60)->nullable();
            $t->string('frequency', 60)->nullable();
            $t->string('duration', 60)->nullable();
            $t->string('instructions', 200)->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prescription_items');
        Schema::dropIfExists('prescriptions');
    }
};
