<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ChannelConfigTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        \DB::table('channel_config')->insert(array (
            0 =>
            array (
                'id' => 1,
                'data' => '{"goState":1,"shopKm":"3","changState":1,"pageState":1,"showLabelState":0,"orderInfoState":1,"storeId":2,"km":"10","ident":"storeBasicSetting","identName":"\\u95e8\\u5e97\\u57fa\\u672c\\u8bbe\\u7f6e","uniacid":1}',
                'uniacid' => 1,
                'ident' => 'storeBasicSetting',
                'name' => '门店基本设置',
                'created_at' => '2023-04-07 15:10:36',
                'updated_at' => '2023-04-08 09:48:16',
                'deleted_at' => NULL,
            ),
            1 =>
            array (
                'id' => 2,
                'data' => '{"integralState":0,"giveType":1,"giveTime":2,"oneYuanGive":"1","onePieceGive":"1","oneOrderGive":"1","ident":"integralSetting","identName":"\\u79ef\\u5206\\u8bbe\\u7f6e","uniacid":1}',
                'uniacid' => 1,
                'ident' => 'integralSetting',
                'name' => '积分设置',
                'created_at' => '2023-04-07 21:06:09',
                'updated_at' => '2023-04-08 10:03:59',
                'deleted_at' => NULL,
            ),
            2 =>
            array (
                'id' => 3,
                'data' => '{"growthState":1,"giveType":1,"giveTime":1,"checkList":["phone","nickname","birthday","realname","sexual"],"oneYuanGive":"1","onePieceGive":"1","oneOrderGive":"1","ident":"growthSetting","identName":"\\u6210\\u957f\\u503c\\u8bbe\\u7f6e","uniacid":1}',
                'uniacid' => 1,
                'ident' => 'growthSetting',
                'name' => '成长值设置',
                'created_at' => '2023-04-07 21:06:22',
                'updated_at' => '2023-04-08 09:54:25',
                'deleted_at' => NULL,
            ),
            3 =>
            array (
                'id' => 4,
                'data' => '{"orderPriority":1,"onAutoOrder":1,"autoOrder":[],"userOverTime":10,"shopOverTime":10,"onSelfOrder":1,"chSelfType":[],"selfTakingTime":10,"selfAccomplishTime":10,"selfAppointTime":10,"selfAppAccomplishTime":10,"onTakeOutOrder":1,"chTakeOutType":[],"takeOutTakingTime":10,"takeOutAccomplishTime":10,"takeOutAppointTime":10,"takeOutAppAccomplishTime":10,"onSelfOrderWrite":2,"daySelfStyle":[1],"paySkip":1,"shopDistance":3,"onShopCheck":1,"onOrderRemarks":2,"onSelfRemarks":2,"selfDefaultPrompt":null,"onTakeOutRemarks":2,"takeOutDefaultPrompt":null,"onUserAllowRefunds":2,"onShopAllowRefunds":2,"onShopAllowRefundsType":[],"onShopRefundReview":2,"onSelfRefundReview":2,"refundTime":null,"onOvertime":2,"onRefundReason":2,"ident":"orderSetting","identName":"\\u8ba2\\u5355\\u8bbe\\u7f6e"}',
                'uniacid' => 1,
                'ident' => 'orderSetting',
                'name' => '订单设置',
                'created_at' => '2023-04-08 09:47:19',
                'updated_at' => '2023-04-08 09:47:19',
                'deleted_at' => NULL,
            ),
            4 =>
            array (
                'id' => 5,
                'data' => '{"state":0,"topUpPrice":0,"storeType":1,"ruleState":1,"ident":"storageVal","identName":"\\u50a8\\u503c\\u8bbe\\u7f6e"}',
                'uniacid' => 1,
                'ident' => 'storageVal',
                'name' => '储值设置',
                'created_at' => '2023-04-08 10:03:32',
                'updated_at' => '2023-04-08 10:03:32',
                'deleted_at' => NULL,
            ),
        ));
    }
}
