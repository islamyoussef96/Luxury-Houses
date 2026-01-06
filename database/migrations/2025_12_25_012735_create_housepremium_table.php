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
        Schema::create('housepremium', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('housedata_id')->nullable();
            $table->foreign('housedata_id')->references('id')->on('housedata')->onDelete('cascade');
            $table->boolean('Top_Position')->default(false);
            $table->boolean('Last_Minutes')->default(false);
            $table->boolean('Last_Minutes_Admin_Approval')->default(false);
            $table->boolean('Top_Position_Admin_Approval')->default(false);
            $table->boolean('Mark_As_Read')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('housepremium');
    }
};
