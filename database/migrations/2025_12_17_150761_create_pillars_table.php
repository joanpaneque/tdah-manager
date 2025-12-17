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
        Schema::create('pillars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('pillars')->nullOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->enum('type', ['category', 'person', 'project', 'custom'])->default('custom');
            $table->text('description')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'slug']);
            $table->index('parent_id');
            $table->index(['user_id', 'parent_id']);
            $table->index('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pillars');
    }
};
