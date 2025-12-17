<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('context_frames', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['closed'])->default('closed');
            $table->text('summary');
            $table->jsonb('messages_json')->nullable();
            $table->float('value_score')->nullable();
            $table->integer('message_count')->default(0);
            $table->timestamps();

            $table->index('user_id');
            $table->index('status');
            $table->index(['user_id', 'status', 'created_at']);
        });

        // Add vector column using raw SQL (Laravel doesn't support vector type natively)
        DB::statement('ALTER TABLE context_frames ADD COLUMN embedding vector(1536)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('context_frames');
    }
};
