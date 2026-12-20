<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tienda_configuraciones', function (Blueprint $table) {
            $table->id();

            $table->string('nombre_tienda')->default('TIENDA CLAN OF GAMERS');
            $table->string('descripcion')->nullable();
            $table->string('telefono', 30)->nullable();
            $table->string('direccion')->nullable();
            $table->string('moneda', 10)->default('PEN');
            $table->string('simbolo_moneda', 5)->default('S/');
            $table->boolean('alertas_stock')->default(true);
            $table->unsignedInteger('stock_minimo_general')->default(5);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tienda_configuraciones');
    }
};
