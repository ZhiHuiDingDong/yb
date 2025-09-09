<?php

use App\Models\GoodsSku;
use App\Models\Recipe\RecipeGoodsSku;
use App\Models\Store\StoreGoodsSku;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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
        $count = DB::table('goods_sku')->where('type', 1)->count();
        $page =  ceil($count / 1000);
        $pageNo = 1;
        for ($i = 0; $i < $page; $i++) {
            $offset = ($i - 1) * 1000;
            $list = DB::table('goods_sku')->where('type', 1)->offset($offset)->limit(1000)->get();
            foreach ($list as $key => $v) {
                $md5 = md5($v->spuId . 'spec:' . 0);
                GoodsSku::where('id', $v->id)->update([
                    'specMd5' => $md5
                ]);
                RecipeGoodsSku::withTrashed()->where('spuId', $v->spuId)->update([
                    'specMd5' => $md5
                ]);
                StoreGoodsSku::withTrashed()->where('spuId', $v->spuId)->update([
                    'specMd5' => $md5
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
