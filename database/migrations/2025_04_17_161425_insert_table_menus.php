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
                'pid' => 481,
                'name' => 'businessExpressDelivery',
                'path' => '/business/expressDelivery',
                'meta' => '{"title":"快递配送","role":"admin"}',
                'component' => '@/views/business/expressDelivery/index.vue',
                'is_type' => 1,
                'is_sort' => 3,
                'roleLevel' => '[1,2]',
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
