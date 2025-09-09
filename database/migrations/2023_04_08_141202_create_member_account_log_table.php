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
        Schema::create('member_account_log', function (Blueprint $table) {
            $table->comment('');
            $table->integer('id', true);
            $table->integer('uniacid')->default(0);
            $table->integer('userId')->default(0);
            $table->integer('channel');
            $table->integer('type');
            $table->string('notes')->nullable();
            $table->string('cat', 20);
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->string('value', 50)->default('0');
            $table->integer('adminId')->default(0);
            $table->string('atLast', 50)->default('0');
            $table->integer('behavior')->default(0)->comment('行为');
            $table->string('orderSn', 50)->nullable()->comment('订单Sn');
            $table->string('vipChange', 50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('member_account_log');
    }
};
