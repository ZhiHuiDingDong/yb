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
            if (!Schema::hasColumn('goods_activity', 'sn')) {
                $table->string('sn')->nullable();
            }
            if (Schema::hasColumn('goods_activity', 'goodData')) {
                $table->longText('goodData')->change();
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
