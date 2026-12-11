<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();

            // Invoice identification
            $table->string('invoice_number', 30)->unique();

            // Related records
            $table->foreignId('appointment_id')
                ->unique()
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('patient_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('patient_name', 150);
            $table->string('patient_phone', 20);
            $table->string('patient_email')->nullable();
            $table->text('patient_address')->nullable();

            // Invoice dates
            $table->date('invoice_date');
            $table->timestamp('issued_at')->nullable();

            // Financial amounts
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('taxable_amount', 12, 2)->default(0);

            // GST snapshot
            $table->string('tax_mode', 10)->default('none');
            $table->decimal('gst_rate', 5, 2)->default(0);
            $table->decimal('cgst_amount', 12, 2)->default(0);
            $table->decimal('sgst_amount', 12, 2)->default(0);
            $table->decimal('igst_amount', 12, 2)->default(0);
            $table->decimal('tax_amount', 12, 2)->default(0);

            // Final amount
            $table->decimal('total_amount', 12, 2)->default(0);

            $table->string('currency', 10)->default('INR');
            $table->string('currency_symbol', 10)->default('₹');

            // Invoice status
            $table->string('status', 20)->default('issued');

            $table->text('notes')->nullable();
            $table->text('cancellation_reason')->nullable();

            $table->timestamps();

            $table->index(['patient_id', 'invoice_date']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};