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
    $table->id();
    $table->string('title', 255);
    $table->longText('description');
    $table->decimal('price', 12, 2);
    $table->decimal('luas_tanah', 10, 2)->nullable();
    $table->decimal('luas_bangunan', 10, 2)->nullable();
    $table->boolean('is_for_sale')->default(true);

    $table->foreignId('users_id')->constrained('users')->cascadeOnDelete();
    $table->foreignId('locations_id')->constrained('locations')->cascadeOnDelete();
    $table->foreignId('types_id')->constrained('types');
    $table->foreignId('statuses_id')->constrained('statuses');

    $table->timestamps();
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
