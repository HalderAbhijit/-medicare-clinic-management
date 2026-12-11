<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();

            $table->string('expense_code', 30)->unique();

            $table->string('category', 100);
            $table->string('title', 200);

            $table->decimal('amount', 12, 2);

            $table->date('expense_date');

            $table->string('payment_method', 30)
                ->default('cash');

            $table->string('vendor_name', 150)->nullable();
            $table->string('reference_number', 100)->nullable();

            $table->text('description')->nullable();

            $table->string('receipt_path')->nullable();

            $table->string('status', 20)->default('paid');

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['expense_date', 'category']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};