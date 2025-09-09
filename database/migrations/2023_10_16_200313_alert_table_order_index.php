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
        Schema::table('order_index', function (Blueprint $table) {
            if (!Schema::hasColumn('order_index', 'isTj')) {
                $table->integer('isTj')->default(0)->comment('是否统计');
            }
        });
        DB::table('order_index')->where('score',0)->update(['score'=>1]);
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
