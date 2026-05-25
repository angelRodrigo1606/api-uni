<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inscripciones', function (Blueprint $table) {
            $table->foreignId('estudiante_id')->constrained('estudiantes', 'estudiante_id')->cascadeOnDelete();
            $table->foreignId('curso_id')->constrained('cursos', 'curso_id')->cascadeOnDelete();
            $table->primary(['estudiante_id', 'curso_id']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inscripciones');
    }
};
