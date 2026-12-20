<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('membership_requests', function (Blueprint $table) {
            $table->foreignId('payment_method_id')
                ->nullable()
                ->constrained('payment_methods')
                ->nullOnDelete();

            $table->string('payment_method_name', 100)->nullable();
            $table->string('payment_account_holder', 150)->nullable();
            $table->string('payment_account_number', 100)->nullable();
            $table->string('payment_qr_snapshot')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('membership_requests', function (Blueprint $table) {
            $table->dropForeign(['payment_method_id']);

            $table->dropColumn([
                'payment_method_id',
                'payment_method_name',
                'payment_account_holder',
                'payment_account_number',
                'payment_qr_snapshot',
            ]);
        });
    }
};
