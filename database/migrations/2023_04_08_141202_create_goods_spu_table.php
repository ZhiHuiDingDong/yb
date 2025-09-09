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
        Schema::create('goods_spu', function (Blueprint $table) {
            $table->comment('');
            $table->bigIncrements('id');
            $table->integer('sort')->default(0)->comment('排序');
            $table->string('name')->default('')->comment('商品名称');
            $table->integer('type')->default(1)->comment('商品类型:1实物商品,2加料商品');
            $table->integer('uniacid')->default(0)->comment('平台Id');
            $table->text('catId')->nullable()->comment('商品分类');
            $table->text('labelId')->nullable()->comment('商品标签id');
            $table->integer('markId')->default(0)->comment('商品角标id');
            $table->string('pinYin')->nullable()->comment('拼音助记码');
            $table->integer('initialSales')->default(0)->comment('初始销量');
            $table->integer('sales')->default(0)->comment('实际销量');
            $table->integer('isExhibition')->default(0)->comment('是否为展示商品');
            $table->integer('unitId')->default(0)->comment('单位');
            $table->string('logo')->nullable()->comment('拼音助记码');
            $table->string('cover')->nullable()->comment('封面');
            $table->text('images')->comment('详情图');
            $table->string('video')->nullable()->comment('视频');
            $table->integer('isShow')->default(0)->comment('是否为展示商品');
            $table->integer('specSwitch')->default(0)->comment('规格开关');
            $table->text('specData')->comment('规格数据');
            $table->integer('attrSwitch')->default(0)->comment('属性开关');
            $table->text('attrData')->comment('属性数据');
            $table->integer('materialSwitch')->default(0)->comment('加料开关');
            $table->text('materialData')->comment('加料数据');
            $table->integer('salesTimeSwitch')->default(0)->comment('时段销售开关');
            $table->text('salesTimeData')->comment('时段销售数据');
            $table->integer('salesType')->default(1)->comment('售卖方式 1:可单独购买份数0:赠品或套餐商品');
            $table->integer('orderlimitSwitch')->default(0)->comment('每单限购开关');
            $table->integer('orderlimit')->default(0)->comment('每单限购数量');
            $table->integer('userlimitSwitch')->default(0)->comment('每人限购开关');
            $table->integer('userlimit')->default(0)->comment('每人限购数量');
            $table->integer('daylimitSwitch')->default(0)->comment('每天限购开关');
            $table->integer('daylimit')->default(0)->comment('每天限购数量');
            $table->integer('oneDeliverySwitch')->default(0)->comment('单点不送');
            $table->string('shareTitle', 100)->nullable()->comment('分享标题');
            $table->string('shareImage')->nullable()->comment('分享图片');
            $table->string('shareNotes')->nullable()->comment('分享备注');
            $table->timestamps();
            $table->softDeletes();
            $table->integer('min')->default(0)->comment('最小购买份数');
            $table->string('desc')->nullable()->comment('简介');
            $table->integer('vipPriceSwitch')->default(0);
            $table->integer('state')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('goods_spu');
    }
};
