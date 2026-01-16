<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id('booking_id');
            $table->dateTime('start_datetime')->nullable();
            $table->dateTime('end_datetime')->nullable();
            $table->string('status')->default('scheduled');
            $table->timestamps();
            $table->foreignId('request_id')->constrained('service_requests','request_id')->onDelete('cascade');
            $table->foreignId('client_id')->constrained('users','user_id')->onDelete('cascade');
            $table->foreignId('provider_id')->constrained('users','user_id')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('bookings');
    }
};