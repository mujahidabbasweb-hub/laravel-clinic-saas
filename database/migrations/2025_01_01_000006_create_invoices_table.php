<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $t) {
            $t->id();
            $t->string('invoice_number', 30)->unique();
            $t->foreignId('appointment_id')->unique()->constrained()->cascadeOnDelete();
            $t->foreignId('doctor_id')->constrained('users')->restrictOnDelete();
            $t->foreignId('patient_id')->constrained('users')->restrictOnDelete();
            $t->decimal('amount', 10, 2);
            $t->decimal('discount', 10, 2)->default(0);
            $t->decimal('total', 10, 2);
            $t->enum('status', ['unpaid', 'paid', 'cancelled'])->default('unpaid');
            $t->enum('payment_method', ['cash', 'jazzcash', 'easypaisa', 'bank'])->nullable();
            $t->string('payment_reference', 80)->nullable();
            $t->timestamp('paid_at')->nullable();
            $t->string('notes', 500)->nullable();
            $t->timestamps();
            $t->index(['doctor_id', 'status']);
            $t->index(['patient_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
