<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Create HNSW index for vector similarity search
        DB::statement('CREATE INDEX IF NOT EXISTS context_frames_embedding_idx ON context_frames USING hnsw (embedding vector_cosine_ops) WITH (m = 16, ef_construction = 64);');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS context_frames_embedding_idx;');
    }
};
