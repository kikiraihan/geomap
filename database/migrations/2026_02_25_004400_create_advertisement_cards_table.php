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
        Schema::create('advertisement_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blog_id')->constrained('blogs')->cascadeOnDelete();
            $table->string('title', 255);
            $table->string('icon', 100)->default('fas fa-map-marked-alt');
            $table->text('message');
            $table->string('whatsapp_number', 20);
            $table->text('whatsapp_message')->nullable();
            $table->string('button_text', 100)->default('Hubungi Kami');
            $table->string('button_icon', 100)->default('fab fa-whatsapp');
            $table->string('card_bg_color', 30)->default('bg-alt');
            $table->string('card_text_color', 30)->default('text-primary-dark');
            $table->string('button_bg_color', 30)->default('bg-accent');
            $table->string('button_text_color', 30)->default('text-white');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('advertisement_cards');
    }
};
