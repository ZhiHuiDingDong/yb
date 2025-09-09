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
        Schema::create('handover', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('sort');
            $table->integer('uniacid')->default(0)->comment('店铺id')->index('index_uniacid');
            $table->integer('storeId')->default(0)->comment('门店id')->index('index_storeId');
            $table->integer('adminId')->default(0)->comment('收银员id')->index('index_adminId');
            $table->integer('state')->default(0)->comment('状态：0未交班,1已交班');
            $table->timestamp('startTime')->nullable();
            $table->timestamp('endTime')->nullable();
            $table->longText('contents');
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
        //
    }
};
