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
        Schema::table('order_collect', function (Blueprint $table) {
            if (!Schema::hasColumn('order_collect', 'images')) {
                $table->string('images')->nullable()->comment('背景图');
            }
            if (!Schema::hasColumn('order_collect', 'body')) {
                $table->text('body')->comment('集点活动点数');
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
