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
        Schema::table('table_type', function (Blueprint $table) {
            if (!Schema::hasColumn('table_type', 'sort')) {
                $table->integer('sort')->default(0)->comment('排序');
            }
        });
        Schema::table('table_area', function (Blueprint $table) {
            if (!Schema::hasColumn('table_area', 'sort')) {
                $table->integer('sort')->default(0)->comment('排序');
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
