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
        DB::table('menus')->insert([
            'pid' => 491,
            'name' => 'luckywheel',
            'path' => '/marketing/luckywheel',
            'meta' => '{"title":"幸运大转盘","role":"admin","belong":"/marketing/activity"}',
            'component' => '@/views/marketing/luckywheel/index.vue',
            'is_type' => 1,
            'is_sort' => 3,
            'roleLevel' => '[1,2]',
            'isolate' => 1,
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('menus')->where('name', 'luckywheel')->delete();
    }
};
