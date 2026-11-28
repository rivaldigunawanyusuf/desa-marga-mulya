<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buyer_inquiries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->string('commodity_name');
            $table->string('buyer_name');
            $table->string('buyer_institution')->nullable();
            $table->string('buyer_whatsapp');
            $table->unsignedInteger('quantity');
            $table->string('unit', 20)->default('kg');
            $table->decimal('target_moisture', 4, 1)->nullable();
            $table->string('needed_date')->nullable();
            $table->string('delivery_location');
            $table->text('notes')->nullable();
            $table->enum('status', ['baru', 'diproses', 'selesai'])->default('baru');
            $table->text('admin_notes')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buyer_inquiries');
    }
};
