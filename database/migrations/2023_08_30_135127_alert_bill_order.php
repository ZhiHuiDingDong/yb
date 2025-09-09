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
        Schema::table('order_bill', function (Blueprint $table) {
            if (!Schema::hasColumn('order_bill', 'payTempId')) {
                $table->integer('payTempId')->default(0)->comment('支付渠道');
            }
            if (!Schema::hasColumn('order_bill', 'profit_sharing')) {
                $table->integer('profit_sharing')->default(0)->comment('是否需要分账');
            }
            if (!Schema::hasColumn('order_bill', 'sharingState')) {
                $table->integer('sharingState')->default(0)->comment('分账状态');
            }
            if (!Schema::hasColumn('order_bill', 'sharingState')) {
                $table->text('sharingData')->comment('分账数据');
            }
            if (!Schema::hasColumn('order_bill', 'sharingTransaction_id')) {
                $table->string('sharingTransaction_id')->nullable()->comment('第三方订单号');
            }
            if (!Schema::hasColumn('order_bill', 'msg')) {
                $table->string('msg')->nullable()->comment('错误提示');
            }
            if (!Schema::hasColumn('order_bill', 'sharingMoney')) {
                $table->decimal('sharingMoney')->default(0)->comment('可分账金额');
            }
            if (!Schema::hasColumn('order_bill', 'thirdNo')) {
                $table->string('thirdNo')->nullable()->comment('第三方支付订单号');
            }
            if (!Schema::hasColumn('order_bill', 'realityMoney')) {
                $table->decimal('realityMoney')->default(0)->comment('实际分账金额');
            }
            if (!Schema::hasColumn('order_bill', 'sharingSn')) {
                $table->string('sharingSn')->nullable()->comment('分账订单号');
            }
            if (!Schema::hasColumn('order_bill', 'mchId')) {
                $table->string('mchId')->nullable()->comment('分账商户号');
            }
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
