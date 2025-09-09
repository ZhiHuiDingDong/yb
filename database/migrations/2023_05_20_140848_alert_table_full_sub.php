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
        Schema::table('fullsub', function (Blueprint $table) {
            if (!Schema::hasColumn('fullsub', 'rulesType')) {
                $table->integer('rulesType')->default(1)->comment('满减类型 1 阶梯满减 2循环满减');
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
