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
        Schema::create('member_address', function (Blueprint $table) {
            $table->comment('');
            $table->bigIncrements('id');
            $table->integer('uniacid')->default(0)->comment('平台ID');
            $table->integer('userId')->default(0)->comment('用户ID');
            $table->string('address')->default('0')->comment('用户ID');
            $table->string('contact')->default('')->comment('联系人');
            $table->decimal('lat', 9, 6)->default(0)->comment('用户ID');
            $table->decimal('lng', 9, 6)->default(0)->comment('用户ID');
            $table->string('mobile')->default('')->comment('手机号');
            $table->integer('isDefault')->default(0)->comment('默认');
            $table->string('call')->default('')->comment('称呼');
            $table->string('label')->default('')->comment('标签');
            $table->timestamps();
            $table->softDeletes();
            $table->string('regionId')->nullable()->default('[]')->comment('区域id');
            $table->string('description')->nullable()->comment('区域id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('member_address');
    }
};
