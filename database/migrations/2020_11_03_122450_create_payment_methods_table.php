<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentMethodsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('shopier_api_key')->nullable();
            $table->string('shopier_api_secret')->nullable();
            $table->string('shopier_site_index')->nullable();
            $table->string('shipy_api_key')->nullable();
            $table->string('paytr_merchant_id')->nullable();
            $table->string('paytr_merchant_key')->nullable();
            $table->string('paytr_merchant_salt')->nullable();
            $table->string('weepay_dealer_id')->nullable();
            $table->string('weepay_api_key')->nullable();
            $table->string('weepay_secret_key')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('payment_methods');
    }
}
