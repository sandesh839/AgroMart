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
        Schema::create('discount_coupons', function (Blueprint $table) {
            $table->id();
        //the discount coupon code
            $table->string('code');

            //the hunam readable discount coupon code name
            $table->string('name')->nullable();

            //the discription of the discount coupon--not necessary
            $table->text('description')->nullable();

            //the max uses of the discount coupon
            $table->integer('max_uses')->nullable();

            //how many times the discount coupon has been used
            $table->integer('max_uses_user')->nullable();

            //whether or not coupon is apercentage or a fixed amount
            $table->enum('type', ['percent', 'fixed'])->default('fixed');

            //the amount to discount based on the type
            $table->double('discount_amount', 10, 2);

            $table->double('min_amount', 10, 2)->nullable();

            //for status
            $table->integer('status')->default(1);

            //when the coupons begins
            $table->timestamp('start_at')->nullable();

            //when the coupons expires
            $table->timestamp('expires_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discount_coupons');
    }
};
