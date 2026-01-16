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
    Schema::create('productos', function (Blueprint $table) {
        $table->id();

        $table->string('nombre', 150);
        $table->text('descripcion')->nullable();

        $table->string('marca', 100)->nullable();
        $table->string('modelo', 100)->nullable();

        $table->decimal('costo', 10, 2);
        $table->string('capacidad', 100)->nullable();

        $table->string('tipo', 50)->nullable(); 
        $table->integer('stock')->default(0);

        $table->date('fecha_cotizacion')->nullable();
        $table->string('referencia', 255)->nullable();

        $table->enum('estado', ['activo', 'inactivo'])->default('activo');

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
