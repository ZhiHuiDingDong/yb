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
            if (!Schema::hasColumn('inStore_order', 'payType')) {
                $table->integer('payType')->default(0)->comment('1餐前支付2餐后支付');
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
