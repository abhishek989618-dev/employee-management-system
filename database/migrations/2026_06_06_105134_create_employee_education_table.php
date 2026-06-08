<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('employee_education', function ($table) {

    $table->id();

    $table->foreignId('employee_profile_id')
          ->constrained()
          ->cascadeOnDelete();

    $table->string('certificate_name');
    $table->string('institute_name');
    $table->year('year_of_completion');

    $table->string('document_file')
          ->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_education');
    }
};
