<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('member_qrcode', function (Blueprint $table) {
            $table->id();
            $table->integer('uniacid')->default(0)->comment('店铺id')->index('index_uniacid');
            $table->integer('userId')->default(0)->comment('门店id')->index('index_userId');
            $table->string('qrcode')->nullable()->comment('门店id');
            $table->text('oneCode')->comment('门店id');
            $table->text('towCode')->comment('门店id');
            $table->timestamp('expired')->nullable();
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
        Schema::dropIfExists('member_qr_code');
    }
};
