<?php

use App\Models\Recipe\RecipeGoodsSku;
use App\Models\Store\StoreGoodsSku;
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
        $count = DB::table('goods_spu')->count();
        $page =  ceil($count / 1000);
        $pageNo = 1;
        for ($i = 0; $i < $page; $i++) {
            $offset = ($i - 1) * 1000;
            $list = DB::table('goods_spu')->offset($offset)->limit(1000)->get();
            foreach ($list as $key => $v) {
                RecipeGoodsSku::where('spuId', $v->id)->update([
                    'type' => $v->specSwitch == 0 ? 1 : 2
                ]);
                StoreGoodsSku::where('spuId', $v->id)->update([
                    'type' => $v->specSwitch == 0 ? 1 : 2
                ]);
            }
        }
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
