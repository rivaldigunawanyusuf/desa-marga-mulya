<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('alt_text');
            $table->enum('media_type', ['photo', 'video'])->default('photo');
            $table->string('file_path');
            $table->enum('category', ['kegiatan', 'pertanian', 'infrastruktur', 'umkm'])->default('kegiatan');
            $table->text('description')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();

            $table->index(['category', 'media_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galleries');
    }
};
