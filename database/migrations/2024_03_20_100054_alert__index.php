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
        Schema::table('apply', function (Blueprint $table) {
            $table->index('createUserId');
            $table->index('adminId');
        });
        Schema::table('attr', function (Blueprint $table) {
            $table->index('storeId');
        });
        Schema::table('channel_config', function (Blueprint $table) {
            $table->index('ident');
        });
        Schema::table('config', function (Blueprint $table) {
            $table->index('ident');
        });
        Schema::table('core_category', function (Blueprint $table) {
            $table->index('storeId');
        });
        Schema::table('core_file', function (Blueprint $table) {
            $table->index('storeId');
            $table->index('categoryId');
        });
        Schema::table('drag', function (Blueprint $table) {
            $table->index('uniacid');
            $table->index('storeId');
            $table->index('type');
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
