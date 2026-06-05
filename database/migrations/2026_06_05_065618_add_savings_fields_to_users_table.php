<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->decimal('savings_amount', 15, 2)->nullable()->after('balance');
            $table->enum('savings_frequency', [
                'daily', 'weekly', 'bi-weekly', 'monthly', '6-months', 'yearly'
            ])->nullable()->after('savings_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['savings_amount', 'savings_frequency']);
        });
    }
};
