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
        Schema::table('tiktok_verify_list', function (Blueprint $table) {
            if (!Schema::hasColumn('tiktok_verify_list', 'poi_id')) {
                $table->string('poi_id')->comment('抖音门店id');
            }
            if (!Schema::hasColumn('tiktok_verify_list', 'poi_name')) {
                $table->string('poi_name')->comment('抖音门店名称');
            }
            if (!Schema::hasColumn('tiktok_verify_list', 'userId')) {
                $table->string('userId')->comment('后台登录id');
            }
        });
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
