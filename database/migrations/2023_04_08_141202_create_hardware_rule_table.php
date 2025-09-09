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
        Schema::create('hardware_rule', function (Blueprint $table) {
            $table->comment('');
            $table->bigIncrements('id');
            $table->integer('uniacid')->index('uniacidIndex')->comment('平台ID');
            $table->integer('printer_id')->index('printIndex')->comment('打印机ID');
            $table->string('rule_name')->comment('打印机规则名称');
            $table->tinyInteger('print_location')->default(0)->comment('打印位置');
            $table->tinyInteger('order_type')->nullable()->default(1)->comment('订单类型');
            $table->tinyInteger('takeout_business_num')->nullable()->default(0)->comment('外卖商家联打印次数');
            $table->tinyInteger('takeout_customer_num')->default(0)->comment('外卖顾客联打印次数');
            $table->tinyInteger('refund_num')->default(0)->comment('退款订单打印次数');
            $table->tinyInteger('hand_over')->default(0)->comment('交班打印次数');
            $table->timestamps();
            $table->softDeletes();
            $table->integer('storeId')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('hardware_rule');
    }
};
