<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')
                ->constrained('courses')
                ->cascadeOnDelete();
            $table->foreignId('section_id')
                ->nullable()
                ->constrained('course_sections')
                ->nullOnDelete();
            $table->string('title', 200);
            $table->longText('description')->nullable();
            $table->string('attachment_url', 500)->nullable();
            $table->string('attachment_name', 255)->nullable();
            $table->timestamp('due_at')->nullable();
            $table->decimal('max_score', 5, 2)->default(100.00);
            $table->boolean('allow_late')->default(false);
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index('course_id');
            $table->index('due_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};