<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSmsPayOrderTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sms_pay_order', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('outTradeNo', 50)->index('takeOurOrder');
            $table->decimal('money', 10)->default(0);
            $table->integer('number')->default(0);
            $table->integer('source')->default(0);
            $table->integer('userId')->default(0);
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->string('transaction_id', 50);
            $table->integer('uniacid')->nullable()->default(0);
            $table->integer('status')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sms_pay_order');
    }
}
