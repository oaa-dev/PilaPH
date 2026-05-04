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
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('firstname', 200);
            $table->string('lastname', 200);
            $table->string('middlename', 200);
            $table->longText('address')->nullable();
            $table->string('gender', 200);
            $table->date('birthday')->nullable();
            $table->string('contact_number')->nullable();
            $table->date('birthday')->nullable();
            $table->string('logo_url', 500)->nullable();
            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            $table->index('firstname');
            $table->index('lastname');
            $table->index('middlename');
            $table->index('gender');
            $table->index('contact_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
