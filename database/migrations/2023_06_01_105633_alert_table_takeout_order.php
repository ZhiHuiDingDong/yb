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
        Schema::table('takeout_order', function (Blueprint $table) {
            if (!Schema::hasColumn('takeout_order', 'collectId')) {
                $table->integer('collectId')->default(0)->comment('集点活动id');
            }
            if (!Schema::hasColumn('takeout_order', 'collectNum')) {
                $table->integer('collectNum')->default(0)->comment('集点活动点数');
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
