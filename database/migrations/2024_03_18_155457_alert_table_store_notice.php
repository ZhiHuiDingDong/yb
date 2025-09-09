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
        Schema::table('store_notice', function (Blueprint $table) {
            $table->index('uniacid');
            $table->index('type');
        });

        Schema::table('store_notice_ids', function (Blueprint $table) {
            $table->index('uniacid');
            $table->index('storeId');
            $table->index('noticeId');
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
