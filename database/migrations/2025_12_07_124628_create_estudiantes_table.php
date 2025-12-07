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
        Schema::create('estudiantes', function (Blueprint $table) {
    $table->engine = "InnoDB";
    $table->bigIncrements('id');
    $table->string('nombre');
    $table->string('apellido');
    $table->string('ci')->unique();
    $table->string('email')->unique();
    $table->bigInteger('carrera_id')->unsigned();
    $table->timestamps();

    $table->foreign('carrera_id')->references('id')->on('carreras')->onDelete('cascade');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estudiantes');
    }
};
