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
                "baseName" => "生日有礼",
                'baseLogo' => '',
                "status" => 1,
                "appType" => "free",
                "appName" => "sryl"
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
