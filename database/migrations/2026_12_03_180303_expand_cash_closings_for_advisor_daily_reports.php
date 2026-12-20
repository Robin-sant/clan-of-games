<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ampliar los cierres diarios.
        Schema::table('cash_closings', function (Blueprint $table) {
            $table->decimal('daily_target', 10, 2)
                ->default(0)
                ->after('counted_cash');

            // Cuatro filas con nombres e importes editables.
            for ($i = 1; $i <= 4; $i++) {
                $table->string("adjustment_{$i}_name", 100)
                    ->nullable();

                $table->decimal("adjustment_{$i}_amount", 10, 2)
                    ->default(0);
            }
        });

        // Identificar al asesor que registra cada pago de sesión.
        Schema::table('session_payments', function (Blueprint $table) {
            $table->foreignId('registered_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
        });

        // Identificar al asesor que registra cada pago de gasto.
        Schema::table('expense_payments', function (Blueprint $table) {
            $table->foreignId('registered_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('expense_payments', function (Blueprint $table) {
            $table->dropForeign(['registered_by']);
            $table->dropColumn('registered_by');
        });

        Schema::table('session_payments', function (Blueprint $table) {
            $table->dropForeign(['registered_by']);
            $table->dropColumn('registered_by');
        });

        Schema::table('cash_closings', function (Blueprint $table) {
            $columns = ['daily_target'];

            for ($i = 1; $i <= 4; $i++) {
                $columns[] = "adjustment_{$i}_name";
                $columns[] = "adjustment_{$i}_amount";
            }

            $table->dropColumn($columns);
        });
    }
};
