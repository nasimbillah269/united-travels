<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 20)->unique();
            $table->string('type', 30)->index();
            $table->string('name', 120);
            $table->string('phone', 30)->index();
            $table->string('email', 120)->nullable();
            $table->string('service', 120)->nullable();
            $table->string('destination', 120)->nullable();
            $table->string('category', 120)->nullable();
            $table->unsignedTinyInteger('age')->nullable();
            $table->string('qualification', 120)->nullable();
            $table->string('experience', 120)->nullable();
            $table->json('details')->nullable();
            $table->text('message')->nullable();
            $table->string('status', 20)->default('new')->index();
            $table->text('admin_note')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inquiries');
    }
};
