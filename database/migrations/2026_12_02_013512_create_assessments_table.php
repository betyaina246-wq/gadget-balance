<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('patient_id')
                  ->constrained('patients')
                  ->cascadeOnDelete();

            $table->foreignId('assessor_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->date('assessment_date');

            $table->string('assessment_type', 50);

            $table->text('findings')->nullable();
            $table->text('recommendations')->nullable();
            $table->text('evaluation')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessments');
    }
};
