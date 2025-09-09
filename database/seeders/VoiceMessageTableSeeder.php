<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class VoiceMessageTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('voice_message')->delete();
        
        \DB::table('voice_message')->insert(array (
            0 => 
            array (
                'id' => 1,
                'sort' => 1,
                'uniacid' => 52,
                'type' => 'newOrder',
                'num' => '2',
                'voicType' => 0,
                'baseUrl' => '/storage/default/voice/newOrder.mp3',
                'url' => 'https://v3.bkycms.com/storage/default/voice/newOrder.mp3',
                'created_at' => '2023-09-07 15:40:00',
                'updated_at' => '2023-09-09 10:28:49',
                'name' => '新订单提醒（外送/自取）',
            ),
            1 => 
            array (
                'id' => 2,
                'sort' => 3,
                'uniacid' => 52,
                'type' => 'inStoreNewOrder',
                'num' => '4',
                'voicType' => 0,
                'baseUrl' => '/storage/default/voice/inStoreNewOrder.mp3',
                'url' => 'https://v3.bkycms.com/storage/default/voice/inStoreNewOrder.mp3',
                'created_at' => '2023-09-07 15:40:00',
                'updated_at' => '2023-09-09 09:55:17',
                'name' => '新订单提醒（店内）',
            ),
            2 => 
            array (
                'id' => 3,
                'sort' => 2,
                'uniacid' => 52,
                'type' => 'receive',
                'num' => '2',
                'voicType' => 0,
                'baseUrl' => '/storage/default/voice/receive.mp3',
                'url' => NULL,
                'created_at' => '2023-09-07 15:40:00',
                'updated_at' => '2023-09-08 13:39:41',
                'name' => '自动接单提醒（外送/自取/店内）',
            ),
            3 => 
            array (
                'id' => 4,
                'sort' => 4,
                'uniacid' => 52,
                'type' => 'refundApply',
                'num' => '2',
                'voicType' => 0,
                'baseUrl' => '/storage/default/voice/refundApply.mp3',
                'url' => 'https://v3.bkycms.com/storage/default/voice/refundApply.mp3',
                'created_at' => '2023-09-07 15:40:00',
                'updated_at' => '2023-09-09 10:54:06',
                'name' => '订单申请退款（外送/自取）',
            ),
            4 => 
            array (
                'id' => 5,
                'sort' => 5,
                'uniacid' => 52,
                'type' => 'complete',
                'num' => '1',
                'voicType' => 0,
                'baseUrl' => '/storage/default/voice/complete.mp3',
                'url' => NULL,
                'created_at' => '2023-09-07 15:40:00',
                'updated_at' => '2023-09-07 15:40:00',
                'name' => '桌台结账提醒（店内）',
            ),
            5 => 
            array (
                'id' => 6,
                'sort' => 6,
                'uniacid' => 52,
                'type' => 'deliveryAbnormal',
                'num' => '1',
                'voicType' => 0,
                'baseUrl' => '/storage/default/voice/deliveryAbnormal.mp3',
                'url' => NULL,
                'created_at' => '2023-09-07 15:40:00',
                'updated_at' => '2023-09-07 15:40:00',
                'name' => '订单配送异常',
            ),
            6 => 
            array (
                'id' => 7,
                'sort' => 7,
                'uniacid' => 52,
                'type' => 'appointment',
                'num' => '1',
                'voicType' => 0,
                'baseUrl' => '/storage/default/voice/appointment.mp3',
                'url' => 'https://v3.bkycms.com/storage/default/voice/appointment.mp3',
                'created_at' => '2023-09-07 15:40:00',
                'updated_at' => '2023-09-09 09:55:22',
                'name' => '预约订单提醒（外送/自取）',
            ),
        ));
        
        
    }
}