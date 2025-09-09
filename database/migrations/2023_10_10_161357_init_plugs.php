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
                "baseName" => "新人礼包",
                'baseLogo' => NUll,
                "status" => 1,
                "appType" => "free",
                "appName" => "xrlb"
            ],
            [
                "baseName" => "新客专享",
                'baseLogo' => NUll,
                "status" => 1,
                "appType" => "free",
                "appName" => "xkzx"
            ],
            [
                "baseName" => "满减折扣",
                'baseLogo' => NUll,
                "status" => 1,
                "appType" => "free",
                "appName" => "mjzk"
            ],
            [
                "baseName" => "弹窗发券",
                'baseLogo' => NUll,
                "status" => 1,
                "appType" => "free",
                "appName" => "tcfq"
            ],
            [
                "baseName" => "消费有礼",
                'baseLogo' => NUll,
                "status" => 1,
                "appType" => "free",
                "appName" => "xfyl"
            ],
            [
                "baseName" => "集点有礼",
                'baseLogo' => NUll,
                "status" => 1,
                "appType" => "free",
                "appName" => "jdyl"
            ],
            [
                "baseName" => "积分商城",
                'baseLogo' => NUll,
                "status" => 1,
                "appType" => "free",
                "appName" => "jfsc"
            ],
            [
                "baseName" => "积分签到",
                'baseLogo' => NUll,
                "status" => 1,
                "appType" => "free",
                "appName" => "jfqd"
            ],
            [
                "baseName" => "兑换码",
                'baseLogo' => NUll,
                "status" => 1,
                "appType" => "free",
                "appName" => "dhm"
            ],
            [
                "baseName" => "领券活动",
                'baseLogo' => NUll,
                "status" => 1,
                "appType" => "free",
                "appName" => "lqhd"
            ],
            [
                "baseName" => "超级海报",
                'baseLogo' => NUll,
                "status" => 1,
                "appType" => "free",
                "appName" => "cjhb"
            ],
            [
                "baseName" => "小程序创建助手",
                'baseLogo' => NUll,
                "status" => 1,
                "appType" => "free",
                "appName" => "xcxcjzs"
            ]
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
