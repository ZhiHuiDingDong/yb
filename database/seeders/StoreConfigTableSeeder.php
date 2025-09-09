<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class StoreConfigTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {


        \DB::table('store_config')->delete();

        \DB::table('store_config')->insert(array(
            0 =>
            array(
                'id' => 1,
                'data' => '{"takeOrder":1,"takeLiftState":1,"outOrderState":1,"pickupSwitch":"1","takeoutSwitch":"1","takeSubscribe":0,"takeDistanceTipState":1,"takePredictTime":2,"takeEatType":[1,2],"outAppoint":0,"takeLiftPrice":"0","takeMakeTime":"10","ident":"storeSetting","identName":"\\u81ea\\u53d6\\/\\u5916\\u9001\\u8bbe\\u7f6e","outMakeTime":"5","takeDistance":"100"}',
                'storeId' => 1,
                'ident' => 'storeSetting',
                'name' => '自取/外送设置',
                'created_at' => '2023-04-07 14:47:36',
                'updated_at' => '2023-04-08 09:52:44',
                'deleted_at' => NULL,
            ),
        ));
    }
}
