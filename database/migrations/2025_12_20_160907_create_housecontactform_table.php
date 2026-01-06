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
        Schema::create('housecontactform', function (Blueprint $table) {
            $table->id();
            $table->string('First_Name')->nullable();
            $table->string('Email')->nullable();
            $table->string('PhoneNumber')->nullable();
            $table->string('subject')->nullable();
            $table->string('Message')->nullable();
            $table->unsignedBigInteger('housedata_id')->nullable();
            $table->foreign('housedata_id')->references('id')->on('housedata')->onDelete('cascade');

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('housecontactform');
    }
};
