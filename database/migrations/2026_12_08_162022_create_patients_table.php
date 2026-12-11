<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();

            // Permanent patient identification
            $table->string('patient_code', 30)->unique();

            // Basic patient information
            $table->string('name', 150);
            $table->string('phone', 20)->index();
            $table->string('email')->nullable()->index();

            // Optional demographic information
            $table->date('date_of_birth')->nullable();
            $table->string('gender', 20)->nullable();
            $table->text('address')->nullable();

            // Account status
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['name', 'phone']);
        });

        // Link appointments to patient records.
        // Nullable to preserve all existing appointments.
        Schema::table('appointments', function (Blueprint $table) {
            $table->foreignId('patient_id')
                ->nullable()
                ->after('id')
                ->constrained('patients')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('patient_id');
        });

        Schema::dropIfExists('patients');
    }
};