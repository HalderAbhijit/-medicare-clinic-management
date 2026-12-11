<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('invoice_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('payment_reference', 40)->unique();

            $table->date('payment_date');

            $table->decimal('amount', 12, 2);

            $table->string('payment_method', 20);
            // cash, upi, card, bank_transfer, other

            $table->string('transaction_id', 100)->nullable();

            $table->string('status', 20)->default('completed');
            // completed, reversed

            $table->text('notes')->nullable();
            $table->timestamp('recorded_at')->nullable();

            $table->timestamps();

            $table->index(['invoice_id', 'payment_date']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};