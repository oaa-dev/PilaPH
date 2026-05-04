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

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->string('name', 200);
            $table->string('code', 30);
            $table->longText('description')->nullable();
            $table->string('icon', 30);
            $table->string('color', 30);
            $table->string('category', 200)->nullable();

            $table->json('requirements')->nullable();
            $table->json('eligibility')->nullable();

            $table->boolean('is_multi_step')->default(false);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->dateTime('start_at');
            $table->dateTime('end_at');
            $table->timestamps();

            $table->foreign('organization_id')
                ->references('id')
                ->on('organizations')
                ->onDelete('cascade');

            //indexing
            $table->index('name');
            $table->index('code');
            $table->index('icon');
            $table->index('color');
            $table->index('category');
            $table->index('is_multi_step');
            $table->index('sort_order');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
