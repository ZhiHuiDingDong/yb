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
        Schema::create('order_index', function (Blueprint $table) {
            $table->comment('');
            $table->integer('id', true);
            $table->string('orderSn', 100)->unique('orderSn')->comment('订单编号');
            $table->integer('type')->comment('类型');
            $table->integer('payType')->comment('支付类型');
            $table->integer('userId')->comment('用户id');
            $table->string('thirdNo', 50)->comment('第三方订单号');
            $table->integer('uniacid')->default(0);
            $table->integer('payTempId')->default(0)->comment('支付模板id');
            $table->integer('storeId')->default(0);
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->integer('orderId')->default(0);
            $table->integer('score')->default(0)->comment('来源');
            $table->softDeletes();
            $table->integer('state')->default(1)->comment('1待支付2已支付3已退款0已关闭');
            $table->string('payer', 100)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('order_index');
    }
};
