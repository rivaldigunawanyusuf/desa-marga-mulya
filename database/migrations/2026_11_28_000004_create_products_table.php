<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->enum('sector', ['bumdes', 'umkm', 'pesisir'])->default('bumdes');
            $table->enum('category', ['pertanian', 'peternakan', 'umkm']);
            $table->text('description');
            $table->string('price_info');
            $table->unsignedInteger('estimated_price')->nullable();
            $table->boolean('is_current_offer')->default(false);
            $table->string('unit')->default('kg');
            $table->string('harvest_info')->nullable();
            $table->string('verification_label')->nullable();
            $table->enum('status', ['tersedia', 'panen_segera', 'masa_tanam', 'habis'])->default('tersedia');
            $table->string('seller_name');
            $table->string('whatsapp_number')->nullable();
            $table->string('image')->nullable();
            $table->string('image_alt')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();

            $table->index(['sector', 'category', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
