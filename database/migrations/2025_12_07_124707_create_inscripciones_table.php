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
        // database/migrations/xxxx_xx_xx_create_inscripciones_table.php

Schema::create('inscripciones', function (Blueprint $table) {
    $table->id();
    $table->foreignId('estudiante_id')->constrained('estudiantes')->onDelete('cascade');
    $table->foreignId('carrera_id')->constrained('carreras')->onDelete('cascade');
    $table->foreignId('docente_id')->constrained('docentes')->onDelete('cascade');
    $table->date('fecha'); 
    $table->timestamps();
});


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inscripciones');
    }
};
