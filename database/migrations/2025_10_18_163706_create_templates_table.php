<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('templates', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->text('description')->nullable();
            $table->string('thumbnail');
            $table->enum('category', ['classic', 'modern', 'creative', 'ats'])->default('modern');
            $table->boolean('is_premium')->default(false);
            $table->string('blade_view');
            $table->json('styles')->nullable();
            $table->json('settings')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->unsigned()->default(0);
            $table->integer('downloads_count')->unsigned()->default(0);
            $table->timestamps();

            $table->index(['category', 'is_active']);
            $table->index(['is_premium', 'is_active']);
            $table->index('sort_order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('templates');
    }
};
