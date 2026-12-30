<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_years', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g. 2026/2027
            $table->enum('semester', ['Ganjil', 'Genap'])->default('Ganjil');
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_active')->default(false)->index();
            $table->timestamps();
        });

        if (! Schema::hasColumn('student_attendances', 'academic_year_id')) {
            Schema::table('student_attendances', function (Blueprint $table) {
                $table->foreignId('academic_year_id')
                    ->nullable()
                    ->after('class_id')
                    ->constrained('academic_years')
                    ->nullOnDelete();

                $table->index(['academic_year_id', 'attendance_date'], 'student_attendance_ay_date_idx');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('student_attendances', 'academic_year_id')) {
            Schema::table('student_attendances', function (Blueprint $table) {
                $table->dropIndex('student_attendance_ay_date_idx');
                $table->dropConstrainedForeignId('academic_year_id');
            });
        }

        Schema::dropIfExists('academic_years');
    }
};
