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
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // product_id (PK)
            $table->string('name'); // naam
            $table->text('description'); // beschrijving
            $table->string('image_url')->nullable(); // afbeelding_url
            $table->integer('max_stock'); // max_stock
            $table->integer('current_stock'); // current_stock
            $table->enum('status', ['beschikbaar', 'verhuurd', 'onbeschikbaar'])->default('beschikbaar');
            $table->string('seizoen')->nullable(); // seizoen
            $table->decimal('price_per_day', 8, 2); // prijs per dag
            $table->timestamps(); // created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
