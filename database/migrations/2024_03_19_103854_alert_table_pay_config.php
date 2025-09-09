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
        Schema::table('pay_config', function (Blueprint $table) {
            $table->index('payType');
            $table->index('templateId');
            $table->index('storeId');
        });
        Schema::table('pay_template', function (Blueprint $table) {
            $table->index('type');
            $table->index('storeId');
            $table->index('channel');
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
