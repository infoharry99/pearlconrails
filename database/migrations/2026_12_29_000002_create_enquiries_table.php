<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('enquiries')) {
            Schema::create('enquiries', function (Blueprint $table) {
                $table->id();
                $table->string('full_name', 150);
                $table->string('company_name', 150);
                $table->string('country', 100)->nullable();
                $table->string('phone_number', 50)->nullable();
                $table->string('email_address', 150);
                $table->string('subject', 200)->nullable();
                $table->text('message');
                $table->string('referral_source', 100)->nullable();
                $table->string('status', 30)->default('new');
                $table->text('admin_notes')->nullable();
                $table->string('ip_address', 64)->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('enquiries');
    }
};
