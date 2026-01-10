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
        Schema::create('housedata', function (Blueprint $table) {
            $table->id();
            $table->string('Title')->nullable();
            $table->string('SubTitle')->nullable();
            $table->string('Price')->nullable();
            $table->string('KeyWord')->nullable()->unique();
            $table->string('City')->nullable();
            $table->string('Address')->nullable();
            $table->string('Postal_code')->nullable();
            $table->string('Location')->nullable();
            $table->string('Description')->nullable();
            $table->string('NoOfGuests')->nullable();
            $table->string('NoOfBedrooms')->nullable();
            $table->string('NoOfBathrooms')->nullable();
            $table->string('BedType')->nullable();
            $table->string('WifiAvailable')->nullable();
            $table->string('AirConditioning')->nullable();
            $table->string('HeatedPrivatePool')->nullable();
            $table->string('PrivatePool')->nullable();
            $table->string('DogsAllowed')->nullable();
            $table->string('SoakingTub')->nullable();
            $table->string('Owner')->nullable();
            $table->string('Admin_Approval')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('housedata');
    }
};
