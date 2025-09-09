<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeliveryRuleTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {


        \DB::table('delivery_rule')->delete();

        \DB::table('delivery_rule')->insert(array (
            0 =>
            array (
                'id' => 1,
                'uniacid' => 1,
                'name' => '配送模版默认',
                'desc' => '配送模版默认设置，可自行自定义设置',
                'channel' => '[]',
                'deliveryType' => 2,
                'deliveryData' => '[]',
                'receivingMinutes' => 5,
                'advanceOrderMinutes' => 10,
                'advanceOrderType' => 1,
                'loseType' => 1,
                'loseNum' => 3,
                'kmMinutes' => 30,
                'kmPushMinutes' => 5,
                'km' => 3,
                'priceType' => 1,
                'priceFixData' => '{"money":"5"}',
                'priceDistanceData' => '{"startKm":3,"startMoney":5,"pushKm":1,"pushMoney":1}',
                'priceAreaData' => '[]',
                'created_at' => '2023-04-07 14:49:34',
                'updated_at' => '2023-04-08 09:51:02',
                'deleted_at' => NULL,
                'startRule' => '{"type":1,"value":1}',
                'estimate' => 1,
                'callType' => 1,
                'makeMinutes' => 5,
            ),
        ));


    }
}
