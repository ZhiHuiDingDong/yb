<?php

use App\Models\Member\VipPower;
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
        DB::table('member_vip_power')->delete();
        $data = array(
            0 =>
            array(
                'sort' => 1,
                'type' => 'balance',
                'icon' => Storage::disk('public')->url('default/drag/0/') . '/202306161358224168.png',
                'name' => '赠送余额',
                'showName' => '赠送余额',
                'desc' => '赠送余额赠送余额',
                'state' => 1,
                'created_at' => date("Y-m-d H:i:s", time()),
                'updated_at' => date("Y-m-d H:i:s", time()),
                'deleted_at' => NULL,
                'uniacid' => 0,
            ),
            1 =>
            array(
                'sort' => 2,
                'type' => 'integral',
                'icon' => Storage::disk('public')->url('default/drag/0/') . '202306161358223827.png',
                'name' => '赠送积分',
                'showName' => '赠送积分',
                'desc' => '赠送积分赠送积分',
                'state' => 1,
                'created_at' => date("Y-m-d H:i:s", time()),
                'updated_at' => date("Y-m-d H:i:s", time()),
                'deleted_at' => NULL,
                'uniacid' => 0,
            ),
            2 =>
            array(
                'sort' => 2,
                'type' => 'couponGive',
                'icon' => Storage::disk('public')->url('default/drag/0/') . '202306161358228966.png',
                'name' => '赠送优惠券',
                'showName' => '赠送优惠券',
                'desc' => '赠送优惠券赠送优惠券',
                'state' => 1,
                'created_at' => date("Y-m-d H:i:s", time()),
                'updated_at' => date("Y-m-d H:i:s", time()),
                'deleted_at' => NULL,
                'uniacid' => 0,
            ),
            3 =>
            array(
                'sort' => 4,
                'type' => 'discount',
                'icon' => Storage::disk('public')->url('default/drag/0/') . '202306161358229073.png',
                'name' => '商品折扣',
                'showName' => '商品折扣',
                'desc' => '商品折扣商品折扣',
                'state' => 1,
                'created_at' => date("Y-m-d H:i:s", time()),
                'updated_at' => date("Y-m-d H:i:s", time()),
                'deleted_at' => NULL,
                'uniacid' => 0,
            ),
            4 =>
            array(
                'sort' => 5,
                'type' => 'integralMultiplier',
                'icon' => Storage::disk('public')->url('default/drag/0/') . '202306161358224903.png',
                'name' => '积分倍率',
                'showName' => '积分倍率',
                'desc' => '积分倍率积分倍率',
                'state' => 1,
                'created_at' => date("Y-m-d H:i:s", time()),
                'updated_at' => date("Y-m-d H:i:s", time()),
                'deleted_at' => NULL,
                'uniacid' => 0,
            ),
            5 =>
            array(
                'sort' => 6,
                'type' => 'freeMail',
                'icon' => Storage::disk('public')->url('default/drag/0/') . '202306161359348552.png',
                'name' => '免配送费',
                'showName' => '免配送费',
                'desc' => '免配送费免配送费',
                'state' => 1,
                'created_at' => date("Y-m-d H:i:s", time()),
                'updated_at' => date("Y-m-d H:i:s", time()),
                'deleted_at' => NULL,
                'uniacid' => 0,
            ),
        );
        $applys = DB::table('apply')->select(['id'])->get();
        $list = collect($applys)->map(function ($apply, $key) use ($data) {
            return collect($data)->map(function ($item, $key) use ($apply) {
                return  collect($item)->put("uniacid", $apply->id)->toArray();
            });
        })->flatten(1)->values()->toArray();
        VipPower::insert($list);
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
