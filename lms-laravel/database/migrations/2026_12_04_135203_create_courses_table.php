<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')
                ->nullable()
                ->constrained('categories')
                ->nullOnDelete();
            $table->foreignId('lecturer_id')
                ->constrained('users')
                ->restrictOnDelete();
            $table->string('code', 20)->unique();
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->string('semester', 20)->nullable();
            $table->string('academic_year', 20)->nullable();
            $table->string('cover_url', 500)->nullable();
            $table->string('status', 20)->default('DRAFT');
            $table->timestamps();

            $table->index('lecturer_id');
            $table->index('category_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};