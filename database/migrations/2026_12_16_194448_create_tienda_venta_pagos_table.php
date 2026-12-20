<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tienda_venta_pagos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('venta_id')
                ->constrained('tienda_ventas')
                ->restrictOnDelete();

            $table->foreignId('registrado_por')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('metodo_pago', 30);
            $table->decimal('importe', 10, 2);

            $table->timestamp('created_at')->useCurrent();

            $table->index(['metodo_pago', 'created_at']);
            $table->index('registrado_por');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tienda_venta_pagos');
    }
};
