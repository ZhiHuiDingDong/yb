<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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
        $list = array(array(
            'id' => 643,
            'pid' => 477,
            'name' => 'orderThirdParty',
            'path' => '/order/thirdParty',
            'meta' => '{"title":"第三方订单","role":"admin","icon":"icon-disanfangyingyongjiekoupeizhi"}',
            'component' => '@/views/order/douyinWriteOff/index.vue',
            'is_type' => 1,
            'is_sort' => 3,
            'created_at' => NULL,
            'updated_at' => '2023-04-24 17:01:16',
            'deleted_at' => NULL,
            'roleLevel' => '[1,2]',
            'redirect' => NULL,
        ), array(
            'id' => 644,
            'pid' => 642,
            'name' => 'orderDouyinWriteOff',
            'path' => '/order/douyinWriteOff',
            'meta' => '{"title":"抖音核销","role":"admin"}',
            'component' => '@/views/order/douyinWriteOff/index.vue',
            'is_type' => 1,
            'is_sort' => 3,
            'created_at' => NULL,
            'updated_at' => '2023-04-24 17:01:16',
            'deleted_at' => NULL,
            'roleLevel' => '[1,2]',
            'redirect' => NULL,
        ));
        // \DB::table('menus')->insert($list);
        // DB::table('menus')->whereIn('id', [135, 641])->update(['pid' => 91]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
};
