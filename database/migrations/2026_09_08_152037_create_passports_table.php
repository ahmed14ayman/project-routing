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
        Schema::create('passports', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('passport_number');
            $table->string('issuing_country');
            $table->datetime('expiry_date');
            $table->unsignedBigInteger('user_id');//!->nullable() for dissociate() function see __ELOQUENT_ISERT__ and for cascade set null 
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('passports');
    }
};
