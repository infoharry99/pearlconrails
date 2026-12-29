<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('visitor_page_visits')) {
            Schema::create('visitor_page_visits', function (Blueprint $table) {
                $table->id();
                $table->foreignId('visitor_id')->constrained('visitors')->cascadeOnDelete();
                $table->string('ip_address', 64)->index();
                $table->string('page_url', 500);
                $table->string('page_path', 255);
                $table->string('page_title', 255)->nullable();
                $table->string('referrer', 500)->nullable();
                $table->timestamp('visited_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('visitor_page_visits');
    }
};
