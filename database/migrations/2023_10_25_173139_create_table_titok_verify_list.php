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
        Schema::create('tiktok_verify_list', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('uniacid')->default(0)->comment('店铺id')->index('index_uniacid');
            $table->integer('storeId')->default(0)->comment('门店id')->index('index_storeId');
            $table->string('code')->nullable()->comment('抖音团购券码')->index('index_codee');
            $table->string('content')->nullable()->comment('团购内容');
            $table->integer('state')->default(1)->comment('1已核销');
            $table->string('verify_id')->nullable()->comment('代表券码一次核销的唯一标识（验券时返回）(次卡撤销多次时请填0)');
            $table->string('certificate_id')->nullable()->comment('代表一张券码的标识（验券时返回）');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('titok_verify_list');
    }
};
