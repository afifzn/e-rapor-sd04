<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->unsignedInteger('sakit')->default(0);
            $table->unsignedInteger('izin')->default(0);
            $table->unsignedInteger('alpha')->default(0);
            $table->text('catatan_wali')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'academic_year_id'], 'attendances_unique_student_year');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
