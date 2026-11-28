<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citizen_questions', function (Blueprint $table) {
            $table->id();
            $table->string('question', 500);
            $table->boolean('was_answered')->default(false);
            $table->string('refusal_reason')->nullable();
            $table->json('matched_sources_json')->nullable();
            $table->text('answer_excerpt')->nullable();
            $table->enum('status', ['terjawab', 'belum_terjawab', 'dijadikan_konten'])->default('belum_terjawab');
            $table->timestamps();

            $table->index(['status', 'was_answered', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('citizen_questions');
    }
};
