<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class MiniPathTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('mini_path')->delete();
        
        \DB::table('mini_path')->insert(array (
            0 => 
            array (
                'created_at' => NULL,
                'id' => 1,
                'name' => '首页',
                'path' => 'pages/index/index',
                'type' => 'index',
                'updated_at' => NULL,
            ),
            1 => 
            array (
                'created_at' => NULL,
                'id' => 2,
                'name' => '点单页',
                'path' => 'pages/index/goods',
                'type' => 'storeGoods',
                'updated_at' => NULL,
            ),
            2 => 
            array (
                'created_at' => NULL,
                'id' => 3,
                'name' => '我的订单',
                'path' => 'pages/index/order-index',
                'type' => 'orderIndex',
                'updated_at' => NULL,
            ),
            3 => 
            array (
                'created_at' => NULL,
                'id' => 4,
                'name' => '个人中心',
                'path' => 'pages/index/my-index',
                'type' => 'myIndex',
                'updated_at' => NULL,
            ),
            4 => 
            array (
                'created_at' => NULL,
                'id' => 5,
                'name' => '我的地址',
                'path' => 'pages/my/addres/addresses',
                'type' => 'addresses',
                'updated_at' => NULL,
            ),
            5 => 
            array (
                'created_at' => NULL,
                'id' => 6,
                'name' => '餐桌码',
                'path' => 'pages/shop/in/goods',
                'type' => 'table',
                'updated_at' => NULL,
            ),
            6 => 
            array (
                'created_at' => NULL,
                'id' => 7,
                'name' => '门店快餐码',
                'path' => 'pages/shop/in/goods',
                'type' => 'fastfood',
                'updated_at' => NULL,
            ),
            7 => 
            array (
                'created_at' => NULL,
                'id' => 8,
                'name' => '当面付',
                'path' => 'pages/shop/in/dmf',
                'type' => 'personPay',
                'updated_at' => NULL,
            ),
            8 => 
            array (
                'created_at' => NULL,
                'id' => 9,
                'name' => '兑换活动',
                'path' => 'pages/other/coupon/dhm',
                'type' => 'exchange',
                'updated_at' => NULL,
            ),
            9 => 
            array (
                'created_at' => NULL,
                'id' => 10,
                'name' => '领券活动',
                'path' => 'pages/other/coupon/coupondl',
                'type' => 'couponActivity',
                'updated_at' => NULL,
            ),
            10 => 
            array (
                'created_at' => NULL,
                'id' => 11,
                'name' => '领券中心',
                'path' => 'pages/other/coupon/center',
                'type' => 'couponCenter',
                'updated_at' => NULL,
            ),
            11 => 
            array (
                'created_at' => NULL,
                'id' => 12,
                'name' => '订单详情',
                'path' => 'pages/order/detail',
                'type' => 'orderDetail',
                'updated_at' => NULL,
            ),
            12 => 
            array (
                'created_at' => '2023-12-08 16:23:40',
                'id' => 13,
                'name' => '排队取号',
                'path' => 'pages/my/lineup/pdxq',
                'type' => 'queuingUp',
                'updated_at' => '2023-12-08 16:23:40',
            ),
            13 => 
            array (
                'created_at' => '2023-12-09 11:58:07',
                'id' => 14,
                'name' => '门店wifi',
                'path' => 'pages/other/wifi',
                'type' => 'storeWifi',
                'updated_at' => '2023-12-09 11:58:07',
            ),
            14 => 
            array (
                'created_at' => '2023-12-09 11:58:07',
                'id' => 15,
                'name' => '老带新',
                'path' => 'pages/order/invitation/yqyl',
                'type' => 'oldWithNew',
                'updated_at' => '2023-12-09 11:58:07',
            ),
        ));
        
        
    }
}