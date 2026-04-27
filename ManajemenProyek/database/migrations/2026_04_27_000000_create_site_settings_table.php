<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('announcement_is_active')->default(true);
            $table->string('announcement_badge', 120)->nullable();
            $table->string('announcement_title')->nullable();
            $table->text('announcement_text')->nullable();
            $table->string('announcement_link_label', 120)->nullable();
            $table->string('announcement_link_url')->nullable();
            $table->string('whatsapp_number', 30)->nullable();
            $table->string('qris_image_path')->nullable();
            $table->string('qris_title', 120)->nullable();
            $table->text('qris_note')->nullable();
            $table->json('faq_items')->nullable();
            $table->json('routine_schedules')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
