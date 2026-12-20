<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tienda_ventas', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 30)->unique();

            $table->foreignId('usuario_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->decimal('subtotal', 10, 2);
            $table->decimal('total', 10, 2);

            $table->string('metodo_pago', 30);
            $table->decimal('monto_recibido', 10, 2)->nullable();
            $table->decimal('vuelto', 10, 2)->default(0);

            $table->enum('estado', ['completada', 'anulada'])
                ->default('completada');

            $table->foreignId('anulada_por')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('anulada_en')->nullable();
            $table->string('motivo_anulacion')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tienda_ventas');
    }
};
