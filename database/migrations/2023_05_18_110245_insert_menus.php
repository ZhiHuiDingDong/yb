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
        // $list = array(array(
        //     'pid' => 595,
        //     'name' => 'dataDealDl',
        //     'path' => '/data/dealDl',
        //     'meta' => '{"title":"储值对账详情","role":"admin","icon":"icon-shuzhuangtu"}',
        //     'component' => '@/views/data/dealDl/index.vue',
        //     'is_type' => 1,
        //     'is_sort' => 3,
        //     'created_at' => NULL,
        //     'updated_at' => '2023-04-24 17:01:16',
        //     'deleted_at' => NULL,
        //     'roleLevel' => '[2,1]',
        //     'redirect' => NULL,
        // ));
        // \DB::table('menus')->insert($list);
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
