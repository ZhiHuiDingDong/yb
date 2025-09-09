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
        Schema::table('inStore_order', function (Blueprint $table) {
            if (!Schema::hasColumn('inStore_order', 'tableFormat')) {
                $table->string('tableFormat')->nullable()->comment('服务费描述');
            }
            if (!Schema::hasColumn('inStore_order', 'tableNum')) {
                $table->integer('tableNum')->default(0)->comment('服务费数量');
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
        Schema::table('store_order', function (Blueprint $table) {
            //
        });
    }
};
