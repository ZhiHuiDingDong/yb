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
        Schema::create('admin_pay_order', function (Blueprint $table) {
            $table->comment('');
            $table->integer('id', true);
            $table->string('outTradeNo', 20)->default('')->index('takeOutOrder');
            $table->decimal('money', 10)->default(0);
            $table->integer('goodsId')->default(0);
            $table->integer('type')->default(0);
            $table->integer('userId')->default(0)->index('userIndex');
            $table->integer('applyId')->default(0);
            $table->integer('state')->default(0);
            $table->timestamp('created_at')->useCurrent()->index('createdAtIndex');
            $table->timestamp('updated_at')->useCurrent();
            $table->softDeletes();
            $table->integer('payType')->default(0);
            $table->string('transaction_id', 50)->nullable();
            $table->integer('day')->default(0);
            $table->text('attach');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('admin_pay_order');
    }
};
