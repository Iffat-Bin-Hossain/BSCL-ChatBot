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
        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();
            $table->string('session_id');
            $table->text('message');
            $table->longText('response')->nullable();
            $table->enum('message_type', ['user', 'bot'])->default('user');
            $table->float('confidence_score', 8, 2)->nullable();
            $table->unsignedBigInteger('matched_faq_id')->nullable();
            $table->integer('response_time_ms')->nullable();
            $table->ipAddress('user_ip')->nullable();
            $table->timestamps();
            
            $table->index(['session_id', 'created_at']);
            $table->index('message_type');
            $table->foreign('matched_faq_id')->references('id')->on('faqs')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
    }
};
