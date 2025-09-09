<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class MessageConfigTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('message_config')->delete();
        
        \DB::table('message_config')->insert(array (
            0 => 
            array (
                'type' => 'pay',
                'sendType' => 'mini',
                'channel' => 1,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
                'title' => '订单支付成功通知',
                'keyword' => '订单编号,订单金额,支付时间,下单门店,备注',
                'tid' => 516,
                'id' => 66,
                'notes' => NULL,
            ),
            1 => 
            array (
                'type' => 'receive',
                'sendType' => 'mini',
                'channel' => 1,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
                'title' => '商家接单通知',
                'keyword' => '订单编号,商品名称,订单类型,商品名称,备注',
                'tid' => 1129,
                'id' => 67,
                'notes' => NULL,
            ),
            2 => 
            array (
                'type' => 'takeMeal',
                'sendType' => 'mini',
                'channel' => 1,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
                'title' => '取餐提醒',
                'keyword' => '取餐码,商品信息,订单编号,门店名称,门店名称',
                'tid' => 23247,
                'id' => 68,
                'notes' => NULL,
            ),
            3 => 
            array (
                'type' => 'delivery',
                'sendType' => 'mini',
                'channel' => 1,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
                'title' => '订单配送通知',
                'keyword' => '门店名称,订单编号,姓名,地址,温馨提示',
                'tid' => 1128,
                'id' => 69,
                'notes' => NULL,
            ),
            4 => 
            array (
                'type' => 'refund',
                'sendType' => 'mini',
                'channel' => 1,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
                'title' => '退款申请状态通知',
                'keyword' => '订单编号,退款金额,商品名称,退款状态,备注',
                'tid' => 12249,
                'id' => 70,
                'notes' => NULL,
            ),
            5 => 
            array (
                'type' => 'complete',
                'sendType' => 'mini',
                'channel' => 1,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
                'title' => '订单已完成通知',
                'keyword' => '订单状态,订单金额,完成时间,门店名称,备注',
                'tid' => 1571,
                'id' => 71,
                'notes' => NULL,
            ),
            6 => 
            array (
                'type' => 'integralChange',
                'sendType' => 'mini',
                'channel' => 1,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
                'title' => '积分变更通知',
                'keyword' => '当前积分,变动积分,变更原因,变更时间,温馨提示',
                'tid' => 9826,
                'id' => 72,
                'notes' => NULL,
            ),
            7 => 
            array (
                'type' => 'balanceChange',
                'sendType' => 'mini',
                'channel' => 1,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
                'title' => '会员余额变动通知',
                'keyword' => '当前余额,变动金额,变动时间,变动原因,温馨提醒',
                'tid' => 2689,
                'id' => 73,
                'notes' => NULL,
            ),
            8 => 
            array (
                'type' => 'vipChange',
                'sendType' => 'mini',
                'channel' => 1,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
                'title' => '会员等级变动提醒',
                'keyword' => '用户昵称,当前等级,升级时间,变更时间,备注说明,会员等级变动提醒',
                'tid' => 20158,
                'id' => 74,
                'notes' => NULL,
            ),
            9 => 
            array (
                'type' => 'smsPay',
                'sendType' => 'sms',
                'channel' => 1,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
                'title' => '订单支付通知',
                'keyword' => '【签名】您在 ${storeName} 购买的商品已下单成功，请等待门店处理。',
                'tid' => 0,
                'id' => 75,
                'notes' => '订单通知',
            ),
            10 => 
            array (
                'type' => 'smsReceive',
                'sendType' => 'sms',
                'channel' => 1,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
                'title' => '门店接单通知',
                'keyword' => '【签名】您在 ${storeName} 购买的商品已被门店接单。',
                'tid' => 0,
                'id' => 76,
                'notes' => '订单通知',
            ),
            11 => 
            array (
                'type' => 'smsTakeMeal',
                'sendType' => 'sms',
                'channel' => 1,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
                'title' => '取餐通知',
                'keyword' => '【签名】${storeName}：您的商品已制作完成，请前往门店自取。取餐码：${packNo}',
                'tid' => 0,
                'id' => 77,
                'notes' => '订单通知',
            ),
            12 => 
            array (
                'type' => 'smsDelivery',
                'sendType' => 'sms',
                'channel' => 1,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
                'title' => '订单配送通知',
                'keyword' => '【签名】${storeName}：您的商品正在配送中，请耐心等待。',
                'tid' => 0,
                'id' => 78,
                'notes' => '订单通知',
            ),
            13 => 
            array (
                'type' => 'smsRefundApply',
                'sendType' => 'sms',
                'channel' => 1,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
                'title' => '退款申请状态通知',
                'keyword' => '【签名】您购买的${goodsName}退款申请 ${state} ，如有疑问，请联系我们。',
                'tid' => 0,
                'id' => 79,
                'notes' => '订单通知',
            ),
            14 => 
            array (
                'type' => 'smsIntegralChange',
                'sendType' => 'sms',
                'channel' => 1,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
                'title' => '积分变动通知',
                'keyword' => '【签名】亲爱的用户，您的账户积分发生变动，积分：{integral}积分，当前积分：${accountIntegral}，如有疑问，请联系我们。',
                'tid' => 0,
                'id' => 80,
                'notes' => '会员营销通知',
            ),
            15 => 
            array (
                'type' => 'smsBalanceChange',
                'sendType' => 'sms',
                'channel' => 1,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
                'title' => '余额变动通知',
                'keyword' => '【签名】亲爱的用户，您的账户余额发生变动，金额：{money}，当前余额：${balance}，如有疑问，请联系我们。',
                'tid' => 0,
                'id' => 81,
                'notes' => '会员营销通知',
            ),
            16 => 
            array (
                'type' => 'smsVipChange',
                'sendType' => 'sms',
                'channel' => 1,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
                'title' => '会员等级变动通知',
                'keyword' => '【签名】亲爱的用户，恭喜您，您已成功升级为${vipLevel}，将享受更多权益。',
                'tid' => 0,
                'id' => 82,
                'notes' => '会员营销通知',
            ),
            17 => 
            array (
                'type' => 'smsNewOrder',
                'sendType' => 'sms',
                'channel' => 2,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
                'title' => '新订单通知',
                'keyword' => '【签名】${storeName}：店铺有新订单了，请尽快处理。',
                'tid' => 0,
                'id' => 83,
                'notes' => '订单通知',
            ),
            18 => 
            array (
                'type' => 'smsRefundOrder',
                'sendType' => 'sms',
                'channel' => 2,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
                'title' => '申请退款通知',
                'keyword' => '【签名】${storeName}：有用户申请退款了，请尽快处理。',
                'tid' => 0,
                'id' => 84,
                'notes' => '订单通知',
            ),
            19 => 
            array (
                'type' => 'couponOverdue',
                'sendType' => 'mini',
                'channel' => 1,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
                'title' => '优惠券到期通知',
                'keyword' => '券名称,券数量,到期时间,温馨提示',
                'tid' => 33721,
                'id' => 85,
                'notes' => NULL,
            ),
            20 => 
            array (
                'type' => 'coupon',
                'sendType' => 'mini',
                'channel' => 1,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
                'title' => '优惠券到账通知',
                'keyword' => '券名称,优惠券数量,券类型,过期时间,备注',
                'tid' => 3209,
                'id' => 86,
                'notes' => NULL,
            ),
            21 => 
            array (
                'type' => 'activity',
                'sendType' => 'mini',
                'channel' => 1,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
                'title' => '活动开始提醒',
                'keyword' => '活动类型,活动时间,活动描述,温馨提示',
                'tid' => 607,
                'id' => 87,
                'notes' => NULL,
            ),
        ));
        
        
    }
}