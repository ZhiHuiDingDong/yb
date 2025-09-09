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
        \DB::table('message_config')->insert([
            [
                'type' => 'couponOverdue',
                'sendType' => 'mini',
                'channel' => 1,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
                'title' => '优惠券到期通知',
                'keyword' => '券名称,到期时间,券数量,温馨提示',
                'tid' => 33721,
                'notes' => NULL
            ], [
                'type' => 'coupon',
                'sendType' => 'mini',
                'channel' => 1,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
                'title' => '优惠券到账通知',
                'keyword' => '优惠券名称,优惠券数量,优惠券类型,过期时间,备注',
                'tid' => 15855,
                'notes' => NULL,
            ],
            [
                'type' => 'activity',
                'sendType' => 'mini',
                'channel' => 1,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
                'title' => '活动开始提醒',
                'keyword' => '活动类型,活动主题,活动时间,活动描述,温馨提示',
                'tid' => 7372,
                'notes' => NULL,
            ]
        ]);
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
