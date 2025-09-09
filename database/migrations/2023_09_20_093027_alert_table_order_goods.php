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
        Schema::table('order_goods', function (Blueprint $table) {
            if (!Schema::hasColumn('order_goods', 'pack')) {
                $table->integer('pack')->default(0)->comment('是否打包');
            }
        }); 
        Schema::table('instore_cart', function (Blueprint $table) {
            if (!Schema::hasColumn('instore_cart', 'pack')) {
                $table->integer('pack')->default(0)->comment('是否打包');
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
