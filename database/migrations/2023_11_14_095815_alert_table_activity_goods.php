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
        Schema::table('goods_activity_goods', function (Blueprint $table) {
            if (!Schema::hasColumn('goods_activity_goods', 'specMd5')) {
                $table->string('specMd5')->default('')->index('index_specMd5');
            }
            if (!Schema::hasColumn('goods_activity_goods', 'scenario')) {
                $table->string('scenario')->nullable();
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
