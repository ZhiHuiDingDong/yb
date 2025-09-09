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
        Schema::table('goods_activity', function (Blueprint $table) {
            if (!Schema::hasColumn('goods_activity', 'discountLabel')) {
                $table->string('discountLabel')->nullable();
            }
            if (!Schema::hasColumn('goods_activity', 'title')) {
                $table->string('title')->nullable();
            }
            if (Schema::hasColumn('goods_activity', 'sn')) {
                $table->string('sn')->nullable()->change();
            }
            if (!Schema::hasColumn('goods_activity', 'rule')) {
                $table->text('rule')->nullable();
            }
            if (!Schema::hasColumn('goods_activity', 'discountRule')) {
                $table->text('discountRule')->nullable();
            }
        });
        Schema::table('goods_activity_goods', function (Blueprint $table) {
            if (!Schema::hasColumn('goods_activity_goods', 'discountLabel')) {
                $table->string('discountLabel')->nullable();
            }
            if (!Schema::hasColumn('goods_activity_goods', 'rule')) {
                $table->text('rule')->nullable();
            }
            if (!Schema::hasColumn('goods_activity_goods', 'discountRule')) {
                $table->text('discountRule')->nullable();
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
