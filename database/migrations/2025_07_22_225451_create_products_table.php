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
            $table->string('product_id', 6)->unique(); // VARCHAR(6) NOT NULL UNIQUE
            $table->string('product_name'); // VARCHAR(255) NOT NULL
            $table->text('description')->nullable(); // TEXT
            $table->enum('category', ['T-shirt', 'crop-top', 'Hoodie', 'socks', 'cap', 'others']); // ENUM
            $table->enum('size', ['S', 'M', 'L', 'XL', 'XXL'])->nullable(); // ENUM - Now nullable
            $table->decimal('price', 10, 2); // DECIMAL(10,2) NOT NULL
            $table->enum('status', ['in-stock', 'outof-stock']); // ENUM
            $table->enum('type', ['latest update', 'top product'])->nullable(); // ENUM - Now nullable
            $table->string('image')->nullable(); // VARCHAR(255)
            $table->timestamps(); // Adds created_at and updated_at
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
