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
        Schema::create('printer_log', function (Blueprint $table) {
            $table->comment('');
            $table->bigIncrements('id');
            $table->integer('uniacid')->index('uniacidIndex')->comment('平台');
            $table->string('printer_type', 100)->default('1')->comment('打印机类型1飞蛾2易联云');
            $table->string('sn', 30)->comment('打印机编号');
            $table->string('order_sn', 30)->nullable()->index('orderSnIndex')->comment('系统订单编号');
            $table->string('printer_order_id', 30)->nullable()->index('printerOrderIndex')->comment('打印机返回的打印ID');
            $table->string('content')->comment('打印内容');
            $table->string('respond_data')->comment('打印返回的结果');
            $table->string('respond_msg')->comment('打印结果');
            $table->timestamps();
            $table->softDeletes();
            $table->integer('storeId')->nullable();
            $table->integer('printer_id')->nullable();
            $table->integer('origin')->nullable();
            $table->string('printer_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('printer_log');
    }
};
