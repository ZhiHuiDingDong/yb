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
        if (Schema::hasTable('store_notice_ids')) {
            Schema::dropIfExists('ad');
        }
        Schema::create('store_notice_ids', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('uniacid')->default(0)->comment('店铺id');
            $table->string('noticeId', 50)->default('')->comment('公告id');
            $table->integer('storeId')->default(0)->comment('storeId');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('table_store_notice');
    }
};
