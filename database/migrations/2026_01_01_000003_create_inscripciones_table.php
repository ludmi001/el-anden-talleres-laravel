<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inscripciones', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('taller_id')->constrained('talleres')->restrictOnDelete();
            $table->string('nombre_alumno');
            $table->string('email');
            $table->string('telefono')->nullable();
            $table->unique(['taller_id', 'email']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inscripciones');
    }
};
