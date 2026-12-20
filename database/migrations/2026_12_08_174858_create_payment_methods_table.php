<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();

            // Información general
            $table->string('name', 100);
            $table->string('type', 50);

            // Datos de pago
            $table->string('account_holder', 150)->nullable();
            $table->string('account_number', 100)->nullable();

            // Imagen QR
            $table->string('qr_image')->nullable();

            // Instrucciones para el cliente
            $table->text('instructions')->nullable();

            // Estado y orden de visualización
            $table->boolean('active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};
