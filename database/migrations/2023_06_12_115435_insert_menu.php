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
        $list = array(array(
            'id' => 645,
            'pid' => 496,
            'name' => 'channelRegistrationApplet',
            'path' => '/channel/registrationApplet',
            'meta' => '{"title":"快速注册小程序","role":"admin"}',
            'component' => '@/views/channel/registrationApplet/index.vue',
            'is_type' => 1,
            'is_sort' => 3,
            'created_at' => NULL,
            'updated_at' => '2023-06-12',
            'deleted_at' => NULL,
            'roleLevel' => '[1]',
            'redirect' => NULL,
        ));
        //\DB::table('menus')->insert($list);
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
