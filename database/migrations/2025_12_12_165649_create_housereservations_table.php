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
        Schema::create('housereservations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('housedata_id');
            $table->foreign('housedata_id')->references('id')->on('housedata')->onDelete('cascade');
            $table->string('First_Name')->nullable();
            $table->string('Last_Name')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->integer('number_of_guests')->nullable();
            $table->string('PhoneNumber')->nullable();
            $table->string('Email')->nullable();
            $table->string('Comments')->nullable();
            $table->string('OwnerApproval')->nullable();
            $table->string('AdminApproval')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('housereservations');
    }
};
