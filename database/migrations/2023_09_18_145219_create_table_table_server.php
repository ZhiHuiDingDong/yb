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
        Schema::create('table_server', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('sort');
            $table->integer('uniacid')->default(0)->comment('店铺id')->index('index_uniacid');
            $table->integer('storeId')->default(0)->comment('门店id')->index('index_storeId');
            $table->string('name')->nullable()->comment("备注");
            $table->string('type', 1)->default(1)->comment("桌位类型");
            $table->decimal('price', 10, 2)->default(0)->comment("提示次数");
            $table->text('tableId')->nullable()->comment("提示次数");
            $table->timestamps();
        });
        Schema::create('table_server_tableIds', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('uniacid')->default(0)->comment('店铺id')->index('index_uniacid');
            $table->integer('storeId')->default(0)->comment('店铺id')->index('index_storeId');
            $table->integer('serverId')->default(0)->comment('serverId')->index('index_serverId');
            $table->integer('tableId')->default(0)->comment('tableId')->index('index_tableId');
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
        Schema::dropIfExists('table_table_server');
    }
};
