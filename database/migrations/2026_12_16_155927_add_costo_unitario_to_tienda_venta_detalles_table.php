<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tienda_venta_detalles', function (Blueprint $table) {
            $table->decimal('costo_unitario', 10, 2)
                ->default(0)
                ->after('precio_unitario');
        });
    }

    public function down(): void
    {
        Schema::table('tienda_venta_detalles', function (Blueprint $table) {
            $table->dropColumn('costo_unitario');
        });
    }
};
