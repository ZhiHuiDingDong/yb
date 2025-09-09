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
        Schema::create('member_account', function (Blueprint $table) {
            $table->comment('');
            $table->integer('id', true);
            $table->integer('uniacid');
            $table->integer('userId');
            $table->decimal('balance', 10)->default(0);
            $table->integer('integral')->default(0);
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->softDeletes();
            $table->decimal('canWithdrawalAmount', 10)->default(0)->comment('可提现金额');
            $table->decimal('withdrawalAmount', 10)->default(0)->comment('提现中金额');
            $table->decimal('withdrawalCompleteAmount', 10)->default(0)->comment('已提现金额');
            $table->decimal('freezeAmount', 10)->default(0)->comment('分销达人');
            $table->text('withdrawalConfig')->comment('提现账户');
            $table->integer('exp')->default(0);
            $table->integer('state')->default(1)->comment('1正常2冻结');
            $table->decimal('originalMoney', 10)->default(0);
            $table->decimal('giveMoney', 10)->default(0);
            $table->integer('integralState')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('member_account');
    }
};
