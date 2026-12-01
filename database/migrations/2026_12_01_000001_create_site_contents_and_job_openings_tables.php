<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Admin-edited website content. One row per section of config/united.php;
        // a missing row means the section uses the default from the config file.
        Schema::create('site_contents', function (Blueprint $table) {
            $table->id();
            $table->string('key', 60)->unique();
            $table->json('value');
            $table->timestamps();
        });

        // Verified job vacancies shown on /opportunities and destination pages.
        Schema::create('job_openings', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('destination', 120)->index();
            $table->string('city', 120)->nullable();
            $table->string('employer', 150);
            $table->string('category', 120)->nullable();
            $table->string('salary', 150);
            $table->string('working_hours', 150)->nullable();
            $table->string('contract_duration', 150)->nullable();
            $table->string('accommodation', 200)->nullable();
            $table->string('experience', 200)->nullable();
            $table->unsignedInteger('vacancies')->nullable();
            $table->date('deadline')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_published')->default(false)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_openings');
        Schema::dropIfExists('site_contents');
    }
};
