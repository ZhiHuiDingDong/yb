<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class MemberVipPowerTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('member_vip_power')->delete();
        
        \DB::table('member_vip_power')->insert(array (
            0 => 
            array (
                'sort' => 1,
                'type'=>'balance',
                'icon' => Storage::disk('public')->url('default/drag/0/').'/202306161358224168.png',
                'name' => '赠送余额',
                'showName' => '赠送余额',
                'desc' => '赠送余额赠送余额',
                'state' => 1,
                'created_at' => date("Y-m-d H:i:s",time()),
                'updated_at' => date("Y-m-d H:i:s",time()),
                'deleted_at' => NULL,
                'uniacid' => 0,
            ),
            1 => 
            array (
                'sort' => 2,
                'type'=>'integral',
                'icon' => Storage::disk('public')->url('default/drag/0/').'202306161358223827.png',
                'name' => '赠送积分',
                'showName' => '赠送积分',
                'desc' => '赠送积分赠送积分',
                'state' => 1,
                'created_at' => date("Y-m-d H:i:s",time()),
                'updated_at' => date("Y-m-d H:i:s",time()),
                'deleted_at' => NULL,
                'uniacid' => 0,
            ),
            2 => 
            array (
                'sort' => 2,
                'type'=>'couponGive',
                'icon' => Storage::disk('public')->url('default/drag/0/').'202306161358228966.png',
                'name' => '赠送优惠券',
                'showName' => '赠送优惠券',
                'desc' => '赠送优惠券赠送优惠券',
                'state' => 1,
                'created_at' => date("Y-m-d H:i:s",time()),
                'updated_at' => date("Y-m-d H:i:s",time()),
                'deleted_at' => NULL,
                'uniacid' => 0,
            ),
            3 => 
            array (
                'sort' => 4,
                'type'=>'discount',
                'icon' => Storage::disk('public')->url('default/drag/0/').'202306161358229073.png',
                'name' => '商品折扣',
                'showName' => '商品折扣',
                'desc' => '商品折扣商品折扣',
                'state' => 1,
                'created_at' => date("Y-m-d H:i:s",time()),
                'updated_at' => date("Y-m-d H:i:s",time()),
                'deleted_at' => NULL,
                'uniacid' => 0,
            ),
            4 => 
            array (
                'sort' => 5,
                'type'=>'integralMultiplier',
                'icon' => Storage::disk('public')->url('default/drag/0/').'202306161358224903.png',
                'name' => '积分倍率',
                'showName' => '积分倍率',
                'desc' => '积分倍率积分倍率',
                'state' => 1,
                'created_at' => date("Y-m-d H:i:s",time()),
                'updated_at' => date("Y-m-d H:i:s",time()),
                'deleted_at' => NULL,
                'uniacid' => 0,
            ),
            5 => 
            array (
                'sort' => 6,
                'type'=>'freeMailSwitch',
                'icon' => Storage::disk('public')->url('default/drag/0/').'202306161359348552.png',
                'name' => '免配送费',
                'showName' => '免配送费',
                'desc' => '免配送费免配送费',
                'state' => 1,
                'created_at' => date("Y-m-d H:i:s",time()),
                'updated_at' => date("Y-m-d H:i:s",time()),
                'deleted_at' => NULL,
                'uniacid' => 0,
            ),
        ));
    }
}