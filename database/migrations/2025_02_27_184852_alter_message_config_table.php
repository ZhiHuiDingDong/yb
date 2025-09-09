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
        DB::table('message_config')->insert(array (
            0 => [
            'type' => 'smsOpeningReminder',
            'sendType' => 'sms',
            'channel' => 1,
            'deleted_at' => NULL,
            'created_at' => NULL,
            'updated_at' => NULL,
            'title' => '门店开业提醒',
            'keyword' => '【签名】亲爱的客户您好，门店${name}将于${time}正式开业！门店地址${address}开业期间全场[折扣/满减活动]，更有精美礼品相送！，期待您的到来！拒收请回复R',
            'tid' => 0,
            'notes' => '门店开业提醒',
        ],1=>[
            'type' => 'smsCouponExpirationReminder',
            'sendType' => 'sms',
            'channel' => 1,
            'deleted_at' => NULL,
            'created_at' => NULL,
            'updated_at' => NULL,
            'title' => '优惠券到期提醒',
            'keyword' => '【签名】亲爱的${name}，您的${shopname}会员专属优惠即将到期，请抓紧时间来店使用哦！期待您的光临！拒收请回复R',
            'tid' => 0,
            'notes' => '优惠券到期提醒',
        ]));
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {

    }
};
