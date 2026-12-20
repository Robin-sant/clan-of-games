<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Productos consumidos durante las sesiones.
        Schema::create('session_consumptions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('session_id')
                ->constrained('sessions')
                ->restrictOnDelete();

            $table->foreignId('producto_id')
                ->constrained('tienda_productos')
                ->restrictOnDelete();

            $table->unsignedInteger('cantidad');

            $table->decimal('precio_unitario', 10, 2);
            $table->decimal('subtotal', 10, 2);

            $table->enum('estado', [
                'pendiente',
                'pagado',
                'cancelado'
            ])->default('pendiente');

            $table->foreignId('registrado_por')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();

            $table->index(['session_id', 'estado']);
            $table->index(['producto_id', 'created_at']);
        });

        // Convertir el método de pago a VARCHAR para permitir
        // nuevos métodos sin alterar nuevamente la estructura.
        DB::statement("
            ALTER TABLE session_payments
            MODIFY payment_method VARCHAR(30) NOT NULL
        ");

        // Clasificar los pagos existentes como alquiler y mandos.
        // Los registros históricos conservan sus importes y métodos.
        Schema::table('session_payments', function (Blueprint $table) {
            $table->string('concept', 20)
                ->default('session')
                ->after('payment_method');

            $table->index(['session_id', 'concept']);
        });
    }

    public function down(): void
    {
        Schema::table('session_payments', function (Blueprint $table) {
            $table->dropIndex(['session_id', 'concept']);
            $table->dropColumn('concept');
        });

        Schema::dropIfExists('session_consumptions');

        // Se conserva VARCHAR para evitar perder métodos de pago
        // que pudieran haberse registrado posteriormente.
    }
};
