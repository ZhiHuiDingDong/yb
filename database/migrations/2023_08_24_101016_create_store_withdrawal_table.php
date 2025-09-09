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
        Schema::create('store_withdrawal', function (Blueprint $table) {
            $table->comment('');
            $table->increments('id');
            $table->integer('storeId')->default(0)->index('storeId');
            $table->text('withdrawalConfig');
            $table->text('rateConfig');
            $table->decimal('withdrawalMoney', 10);
            $table->decimal('serviceMoney', 10);
            $table->decimal('money', 10);
            $table->integer('state')->default(0);
            $table->string('notes', 255)->nullable();
            $table->integer('uniacid')->default(0)->index('uniacid');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->softDeletes();
            $table->timestamp('lastTime')->useCurrent();
            $table->integer('type')->default(0);
            $table->integer('channel')->default(0);
            $table->string('withdrawalType', 50)->default('0')->comment('提现类型 ');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('store_withdrawal');
    }
};
