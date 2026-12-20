<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cash_closings', function (Blueprint $table) {
            $table->decimal('opening_fund_amount', 10, 2)
                ->default(0);

            $table->decimal('opening_fund_spent_snapshot', 10, 2)
                ->default(0);

            $table->decimal('opening_fund_remaining_snapshot', 10, 2)
                ->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('cash_closings', function (Blueprint $table) {
            $table->dropColumn([
                'opening_fund_amount',
                'opening_fund_spent_snapshot',
                'opening_fund_remaining_snapshot',
            ]);
        });
    }
};