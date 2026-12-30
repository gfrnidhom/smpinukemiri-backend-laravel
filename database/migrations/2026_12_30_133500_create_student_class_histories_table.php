<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE students MODIFY COLUMN status VARCHAR(30) NOT NULL DEFAULT 'active'");
        } else {
            Schema::table('students', function (Blueprint $table) {
                $table->string('status', 30)->default('active')->change();
            });
        }

        Schema::create('student_class_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('class_id')->nullable()->constrained('classes')->nullOnDelete();
            $table->foreignId('academic_year_id')->nullable()->constrained('academic_years')->nullOnDelete();
            $table->string('status', 30)->default('active'); // active, promoted, retained, graduated, transferred
            $table->timestamp('promoted_at')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(['student_id', 'academic_year_id'], 'sch_student_ay_idx');
            $table->index(['class_id', 'academic_year_id'], 'sch_class_ay_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_class_histories');
    }
};
