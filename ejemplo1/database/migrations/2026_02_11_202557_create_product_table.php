<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');                 // Nombre del producto
            $table->text('descripcion')->nullable(); // Descripción opcional
            $table->string('codigo')->unique();        // Código único
            $table->decimal('precio', 10, 2);        // Precio
            $table->integer('inventario')->default(0);   // Inventario
            $table->timestamps();                   // created_at y updated_at
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
