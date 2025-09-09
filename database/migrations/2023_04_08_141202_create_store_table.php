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
        Schema::create('store', function (Blueprint $table) {
            $table->comment('');
            $table->bigIncrements('id');
            $table->integer('sort')->default(0)->comment('排序');
            $table->integer('groupId')->default(0)->comment('门店分组');
            $table->string('name')->default('')->comment('门店名称');
            $table->string('storeSn')->default('')->comment('门店编码');
            $table->text('surroundings')->comment('环境图');
            $table->string('region')->default('[]')->comment('省/市/区');
            $table->string('address')->comment('详细地址');
            $table->decimal('lat', 10, 6)->nullable()->comment('lat');
            $table->decimal('lng', 10, 6)->nullable()->comment('lng');
            $table->string('contact')->default('')->comment('联系人');
            $table->string('mobile')->default('')->comment('联系电话');
            $table->string('storeMobile', 50)->nullable();
            $table->text('labelId')->nullable()->comment('门店标签');
            $table->integer('isShowSwitch')->default(1)->comment('是否显示');
            $table->integer('operatingStatus')->default(0)->comment('经营状态');
            $table->integer('businessStatus')->default(0)->comment('营业状态');
            $table->text('businessData')->comment('营业时间');
            $table->string('shareImg')->nullable()->comment('分享图片');
            $table->string('shareTitle')->nullable()->comment('分享描述');
            $table->text('businessLicense')->comment('营业执照');
            $table->text('tradeLicense')->comment('行业许可证');
            $table->integer('takeoutSwitch')->default(1)->comment('外卖开关');
            $table->integer('inStoreSwitch')->default(1)->comment('堂食开关');
            $table->integer('paySwitch')->default(1)->comment('买单业务');
            $table->timestamps();
            $table->softDeletes();
            $table->integer('uniacid')->default(0);
            $table->integer('pickupSwitch')->default(0)->comment('自取开关');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('store');
    }
};
