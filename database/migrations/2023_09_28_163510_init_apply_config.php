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
        DB::table('channel_config')->where('ident', 'reasonConfig')->delete();
        $list = DB::table('apply')->select(['id'])->get();
        foreach ($list as $key => $v) {
            $data[] = array(
                'data' => '{"give":["友情赠送","赠送活动","顾客投诉质量问题"],"goodsDiscount":["友情打折","临时活动","顾客投诉质量问题"],"orderNotes":["全单少辣","全单少油","全单少盐","全单少糖","不加葱","不加香菜"],"orderDiscount":["友情打折","临时活动","顾客投诉质量问题"],"goodsNotes":["少辣","少糖","少盐","少油","不加葱","不加香菜"],"orderFree":["友情打折","临时活动","顾客投诉质量问题"],"backGoods":["未按要求制作","不新鲜","发现异物","上菜慢","错点","多点","估清"]}',
                'uniacid' => $v->id,
                'ident' => 'reasonConfig',
                'name' => '当面付设置',
                'created_at' => '2023-04-08 10:03:32',
                'updated_at' => '2023-04-08 10:03:32',
                'deleted_at' => NULL,
            );
        }
        if ($data) {
            DB::table('channel_config')->insert($data);
        }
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
