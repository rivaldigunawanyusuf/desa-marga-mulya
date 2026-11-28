<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commodity_prices', function (Blueprint $table) {
            $table->id();
            $table->string('commodity_name');
            $table->string('slug')->unique();
            $table->string('unit', 20)->default('kg');
            $table->unsignedInteger('dry_price_per_kg');
            $table->decimal('dry_standard_moisture', 4, 1)->default(14.0);
            $table->string('dry_buyer_label');
            $table->unsignedInteger('wet_price_per_kg')->nullable();
            $table->string('wet_moisture_range')->nullable();
            $table->unsignedInteger('secondary_price_per_kg')->nullable();
            $table->string('secondary_label')->nullable();
            $table->decimal('default_initial_moisture', 4, 1)->default(20.0);
            $table->string('source_authority');
            $table->date('effective_date')->nullable();
            $table->boolean('is_calculator_enabled')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_calculator_enabled', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commodity_prices');
    }
};
