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
        Schema::table('attr', function (Blueprint $table) {
            if (Schema::hasColumn('attr', 'value')) {
                $table->dropColumn('value');
            }
        });
        Schema::table('spec', function (Blueprint $table) {
            if (Schema::hasColumn('spec', 'value')) {
                $table->dropColumn('value');
            }
        });
        Schema::table('goods_spu', function (Blueprint $table) {
            if (Schema::hasColumn('goods_spu', 'attrData')) {
                $table->dropColumn('attrData');
            }
            if (Schema::hasColumn('goods_spu', 'materialData')) {
                $table->dropColumn('materialData');
            }
            if (Schema::hasColumn('goods_spu', 'specData')) {
                $table->dropColumn('specData');
            }
        });

        Schema::table('goods_sku', function (Blueprint $table) {
            if (Schema::hasColumn('goods_sku', 'specName')) {
                $table->dropColumn('specName');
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
