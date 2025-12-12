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
        Schema::create('housesphoto', function (Blueprint $table) {
            $table->id();
            $table->foreignId('housedata_id')->constrained('housedata')->onDelete('cascade');
            $table->string('Photo')->nullable();
            $table->string('PhotoDescription')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('housesphoto');
    }
};
