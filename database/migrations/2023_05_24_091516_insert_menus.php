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
        // $list = array(array(
        //     'pid' => 490,
        //     'name' => 'marketingFreightCoupon',
        //     'path' => '/marketing/freightCoupon',
        //     'meta' => '{"title":"运费券","role":"admin","icon":"icon-shuzhuangtu","belong": "/marketing/freightCoupon"}',
        //     'component' => '@/views/marketing/creatCoupon/freightCoupon.vue',
        //     'is_type' => 1,
        //     'is_sort' => 3,
        //     'created_at' => NULL,
        //     'updated_at' => '2023-04-24 17:01:16',
        //     'deleted_at' => NULL,
        //     'roleLevel' => '[1]',
        //     'redirect' => NULL,
        // ));
        // \DB::table('menus')->insert($list);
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
