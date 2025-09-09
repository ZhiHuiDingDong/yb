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
                'name' => 'marketingSms',
                'path' => '/marketing/marketingSms',
                'meta' => '{"title":"营销短信","role":"admin","belong":"/marketing/awakenConsumption"}',
                'component' => '@/views/marketing/marketingSms/index.vue',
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
