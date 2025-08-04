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
        Schema::create('vendor_bookings', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('language')->default(1)->comment('1= english,2=Arbic');
            $table->string('sector');
            $table->string('email');
            $table->string('name');
            $table->string('phone_number');
            $table->date('booking_Date');
            $table->string('booking_time');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendor_bookings');
    }
};
