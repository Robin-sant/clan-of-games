<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('opening_fund_movements', function (Blueprint $table) {
            $table->id();

            $table->string('movement_type', 20);
            // initial, expense, replenishment

            $table->decimal('amount', 10, 2);

            $table->string('description', 255)->nullable();

            $table->unsignedBigInteger('expense_payment_id')
                ->nullable()
                ->unique();

            $table->unsignedBigInteger('registered_by')->nullable();

            $table->timestamp('created_at')->useCurrent();

            $table->index('movement_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opening_fund_movements');
    }
};
