<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug')->unique();
            $table->string('specialization');
            $table->string('qualification')->nullable();

            $table->unsignedSmallInteger('experience_years')
                ->default(0);

            $table->text('bio')->nullable();
            $table->string('photo')->nullable();

            $table->string('email')->nullable();
            $table->string('phone', 20)->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index('specialization');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};