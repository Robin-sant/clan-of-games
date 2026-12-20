<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tienda_movimientos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('producto_id')
                ->constrained('tienda_productos')
                ->restrictOnDelete();

            $table->enum('tipo', ['entrada', 'salida', 'ajuste']);

            $table->unsignedInteger('cantidad');

            $table->unsignedInteger('stock_anterior');
            $table->unsignedInteger('stock_nuevo');

            $table->string('motivo', 255)->nullable();

            $table->foreignId('registrado_por')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();

            $table->index(['producto_id', 'tipo']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tienda_movimientos');
    }
};
