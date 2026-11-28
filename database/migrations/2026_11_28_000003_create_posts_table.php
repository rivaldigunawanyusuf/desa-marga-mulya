<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->enum('category', ['berita', 'pengumuman', 'agenda', 'layanan', 'edukasi']);
            $table->text('excerpt');
            $table->longText('content');
            $table->string('thumbnail')->nullable();
            $table->string('image_alt')->nullable();
            $table->string('meta_title', 70)->nullable();
            $table->string('meta_description', 170)->nullable();
            $table->string('wa_share_text', 280)->nullable();
            $table->timestamp('event_date')->nullable();
            $table->string('event_location')->nullable();
            $table->unsignedBigInteger('related_product_id')->nullable()->index();
            $table->string('source_reference')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamp('published_at')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();

            $table->index(['category', 'is_published', 'published_at']);
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE posts ADD FULLTEXT posts_search_fulltext (title, excerpt, content)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
