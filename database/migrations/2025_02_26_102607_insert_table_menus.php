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
        DB::table('menus')->insert(array (
            0 => [
            'pid' => 491,
            'name' => 'awakenConsumption',
            'path' => '/marketing/awakenConsumption',
            'meta' => '{"title":"优惠券智能提醒","role":"admin","belong":"/marketing/luckywheel"}',
            'component' => '@/views/marketing/awakenConsumption/index.vue',
            'is_type' => 1,
            'is_sort' => 3,
            'roleLevel' => '[1,2]',
            'isolate' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ],1=>[
                'pid' => 492,
                'name' => 'toker',
                'path' => '/data/toker',
                'meta' => '{"title":"拓客排行","role":"admin","icon":"icon-shuju2"}',
                'component' => '@/views/data/toker/index.vue',
                'is_type' => 1,
                'is_sort' => 3,
                'roleLevel' => '[1]',
                'isolate' => 0,
                'created_at' => now(),
                'updated_at' => now()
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
