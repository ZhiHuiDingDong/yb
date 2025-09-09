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
        DB::update('UPDATE `ybwm_v3_member_bind` LEFT JOIN `ybwm_v3_member` ON `ybwm_v3_member`.`id`=`ybwm_v3_member_bind`.`userId` SET `ybwm_v3_member_bind`.`uniacid`=`ybwm_v3_member`.`uniacid`;');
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
