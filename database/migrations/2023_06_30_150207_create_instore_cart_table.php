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
        if(!Schema::hasTable('instore_cart')){
            Schema::create('instore_cart', function (Blueprint $table) {
                $table->comment('');
                $table->integer('id', true);
                $table->integer('userId');
                $table->integer('spuId');
                $table->integer('tableId');
                $table->string('specMd5')->default('');
                $table->text('attrData')->nullable();
                $table->integer('num')->default(0);
                $table->decimal('price', 10)->default(0);
                $table->decimal('money', 10)->default(0)->comment('商品总销售价:(商品销售价-总优惠)+ 加料金额 ');
                $table->integer('discountType')->default(0);
                $table->decimal('discountMoney', 10)->default(0)->comment('优惠金额');
                $table->decimal('materialMoney', 10)->default(0)->comment('加料金额');
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent();
                $table->string('MD5')->nullable()->unique('index_md5');
                $table->integer('uniacid')->default(0);
                $table->integer('storeId')->default(0);
                $table->integer('discountPice')->default(0);
                $table->integer('discountNum')->default(0);
                $table->decimal('boxPrice', 10)->default(0)->comment('包装费单价');
                $table->decimal('boxMoney', 10)->default(0)->comment('包装费总计');
                $table->decimal('sellMoney', 10)->comment('销售金额=商品销售金额+加料商品');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('takeout_cart');
    }
};
