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
        Schema::create('organizations', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200);
            $table->string('slug', 100)->unique();
            $table->string('type', 50);
            $table->longText('address');
            $table->string('city', 200);
            $table->string('city', 200);
            $table->string('province', 200);
            $table->string('region', 200);
            $table->string('contact_number', 20);
            $table->string('email', 200);
            $table->string('logo_url', 500)->nullable();
            $table->string('timezone', 50)->default('Asia/Manila');
            $table->json('operating_hours');
            $table->json('settings');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            //add indexing
            $table->index('name');
            $table->index('type');
            $table->index('city');
            $table->index('province');
            $table->index('region');
            $table->index('email');
            $table->index('is_active');
            $table->index(['type', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organizations');
    }
};
