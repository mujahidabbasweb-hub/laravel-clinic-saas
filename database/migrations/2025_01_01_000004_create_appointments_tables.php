<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $t) {
            $t->id();
            $t->string('code', 20)->unique();
            $t->foreignId('patient_id')->constrained('users')->restrictOnDelete();
            $t->foreignId('doctor_id')->constrained('users')->restrictOnDelete();
            $t->date('appointment_date');
            $t->time('start_time');
            $t->time('end_time');
            $t->enum('status', ['pending', 'confirmed', 'checked_in', 'completed', 'cancelled', 'no_show'])->default('pending');
            // 1 while the slot is held, NULL once cancelled/no-show. MySQL allows many NULLs in a UNIQUE index,
            // so this gives a database-level guarantee against double booking.
            $t->unsignedTinyInteger('slot_lock')->nullable()->default(1);
            $t->unsignedSmallInteger('queue_number')->nullable();
            $t->text('symptoms');
            $t->text('patient_notes')->nullable();
            $t->timestamps();

            $t->unique(['doctor_id', 'appointment_date', 'start_time', 'slot_lock'], 'uniq_active_slot');
            $t->index(['doctor_id', 'appointment_date', 'status']);
            $t->index(['patient_id', 'appointment_date']);
        });

        Schema::create('appointment_status_histories', function (Blueprint $t) {
            $t->id();
            $t->foreignId('appointment_id')->constrained()->cascadeOnDelete();
            $t->string('status', 20);
            $t->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $t->string('note', 200)->nullable();
            $t->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointment_status_histories');
        Schema::dropIfExists('appointments');
    }
};
