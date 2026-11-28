<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weather_caches', function (Blueprint $table) {
            $table->id();
            $table->string('adm4_code')->unique();
            $table->longText('payload_json');
            $table->timestamp('fetched_at');
            $table->timestamp('expires_at');
            $table->string('source_label')->default('API Terbuka BMKG / infoBMKG');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weather_caches');
    }
};
