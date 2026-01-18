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
    Schema::table('orders', function (Blueprint $table) {
        $table->dropForeign(['status_id']);
        
        $table->foreign('status_id')->references('id')->on('furniture_prices')->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::table('orders', function (Blueprint $table) {
        $table->dropForeign(['status_id']);
        $table->foreign('status_id')->references('id')->on('statuses')->onDelete('cascade');
    });
}
};
