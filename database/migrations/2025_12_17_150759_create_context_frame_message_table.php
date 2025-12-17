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
        Schema::create('context_frame_message', function (Blueprint $table) {
            $table->id();
            $table->foreignId('context_frame_id')->constrained()->cascadeOnDelete();
            $table->foreignId('message_id')->constrained()->cascadeOnDelete();
            $table->integer('order');
            $table->timestamps();

            $table->unique(['context_frame_id', 'message_id']);
            $table->index(['context_frame_id', 'order']);
            $table->index('message_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('context_frame_message');
    }
};
