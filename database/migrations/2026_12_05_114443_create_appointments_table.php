<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();

            $table->string('booking_reference', 30)->unique();

            $table->foreignId('doctor_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('service_id')
                ->constrained()
                ->restrictOnDelete();

            // Patient information
            $table->string('patient_name');
            $table->string('patient_email')->nullable();
            $table->string('patient_phone', 20);

            // Appointment schedule
            $table->date('appointment_date');
            $table->time('appointment_time');

            // Booking status
            $table->string('status', 20)->default('pending');

            // Additional information
            $table->text('patient_message')->nullable();
            $table->text('admin_notes')->nullable();

            $table->timestamp('confirmed_at')->nullable();

            $table->timestamps();

            $table->index([
                'doctor_id',
                'appointment_date',
                'status'
            ]);

            $table->index([
                'patient_phone',
                'appointment_date'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};