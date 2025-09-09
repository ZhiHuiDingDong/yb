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
                "baseName" => "超值换购",
                'baseLogo' => '',
                "status" => 1,
                "appType" => "free",
                "appName" => "tradeInGoods"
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
