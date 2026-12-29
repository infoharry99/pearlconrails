<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('visitors')) {
            Schema::create('visitors', function (Blueprint $table) {
                $table->id();
                $table->string('ip_address', 64)->unique();
                $table->string('country', 100)->nullable();
                $table->string('country_code', 10)->nullable();
                $table->string('region', 100)->nullable();
                $table->string('city', 100)->nullable();
                $table->string('isp', 150)->nullable();
                $table->decimal('latitude', 10, 7)->nullable();
                $table->decimal('longitude', 10, 7)->nullable();
                $table->text('user_agent')->nullable();
                $table->string('browser', 80)->nullable();
                $table->string('platform', 80)->nullable();
                $table->string('device', 40)->nullable();
                $table->string('referrer', 500)->nullable();
                $table->string('first_page', 500)->nullable();
                $table->string('last_page', 500)->nullable();
                $table->unsignedBigInteger('visits_count')->default(1);
                $table->timestamp('first_visited_at')->nullable();
                $table->timestamp('last_visited_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('visitors');
    }
};
