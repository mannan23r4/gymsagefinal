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
        Schema::table('users', function (Blueprint $table) {
            $table->string('fname')->nullable();
            $table->string('lname')->nullable();
            $table->string('username')->unique()->nullable();
            $table->string('confirmpassword')->nullable();
            $table->string('facode1') ->nullable();
            $table->string('facode2')->nullable();
            $table->string('facode3')->nullable();
            $table->string('facode4')->nullable();
            $table->string('facode5')->nullable();
            $table->string('facode6')->nullable();
            $table->string('walletbalance')->nullable();
            $table->string('profilepic')->nullable();
            $table->string('role')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
