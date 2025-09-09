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
        $array = [
            [
                "baseName" => "会员价",
                'baseLogo' => NUll,
                "status" => 1,
                "appType" => "free",
                "appName" => "hyj"
            ],
            [
                "baseName" => "第N件折扣",
                'baseLogo' => NUll,
                "status" => 1,
                "appType" => "free",
                "appName" => "dnjzk"
            ],

        ];
        DB::table('plug')->insert($array);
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
