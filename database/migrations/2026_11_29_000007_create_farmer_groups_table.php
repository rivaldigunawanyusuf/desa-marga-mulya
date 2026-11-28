<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('farmer_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->enum('institution_type', ['poktan', 'gapoktan', 'unit_bumdes'])->default('poktan');
            $table->string('kampung_area');
            $table->string('commodities');
            $table->decimal('land_area_ha', 8, 2)->nullable();
            $table->string('area_source_note');
            $table->string('leader_name')->nullable();
            $table->string('whatsapp_number')->nullable();
            $table->boolean('is_contact_public')->default(false);
            $table->text('planting_calendar')->nullable();
            $table->decimal('estimated_harvest_tons', 8, 2)->nullable();
            $table->decimal('current_stock_tons', 8, 2)->nullable();
            $table->string('harvest_season_note')->nullable();
            $table->enum('verification_status', ['terverifikasi', 'perlu_verifikasi'])->default('perlu_verifikasi');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['institution_type', 'is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('farmer_groups');
    }
};
