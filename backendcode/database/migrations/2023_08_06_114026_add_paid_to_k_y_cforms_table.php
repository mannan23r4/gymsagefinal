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
        Schema::table('k_y_cforms', function (Blueprint $table) {
            $table->string('aadharcardnoimagefront')->nullable();
            $table->string('aadharcardnoimageback')->nullable();
            $table->string('pancardnoimagefront')->nullable();
            $table->string('pancardnoimageback')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('k_y_cforms');
    }};
