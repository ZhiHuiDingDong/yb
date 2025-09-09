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
        Schema::create('store_account', function (Blueprint $table) {
            $table->comment('');
            $table->integer('id', true);
            $table->integer('uniacid')->default(0);
            $table->integer('storeId')->default(0);
            $table->decimal('amount', 10)->default(0)->comment('可提现金额');
            $table->decimal('withdrawalAmount', 10)->nullable()->default(0)->comment('提现金额');
            $table->decimal('withdrawalCompleteAmount', 10)->default(0)->comment('已体现金额');
            $table->decimal('freezeAmount', 10)->default(0)->comment('冻结金额');
            $table->decimal('refundOfAmount', 10)->default(0)->comment('退款中金额');
            $table->decimal('refundAmount', 10)->default(0)->comment('已退款金额');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->text('rateConfig')->nullable();
            $table->text('withdrawalConfig')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('store_account');
    }
};
