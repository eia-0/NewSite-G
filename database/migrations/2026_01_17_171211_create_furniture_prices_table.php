<?php

use Illuminate\Support\Facades\DB;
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
    Schema::create('furniture_prices', function (Blueprint $table) {
        $table->id();
        $table->string('type');
        $table->decimal('price', 10, 2);
        $table->timestamps();
    });


    DB::table('furniture_prices')->insert([
        ['type' => 'табурет', 'price' => 500],
        ['type' => 'стул', 'price' => 1500],
        ['type' => 'кресло', 'price' => 3000],
        ['type' => 'диван', 'price' => 10000],
    ]);
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('furniture_prices');
    }
};
