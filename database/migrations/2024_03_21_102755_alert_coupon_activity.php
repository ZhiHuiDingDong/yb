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
        Schema::table('coupon_activity', function (Blueprint $table) {
            if (!Schema::hasColumn('coupon_activity', 'storeId')) {
                $table->integer('storeId')->default(0)->index('index_storeId')->comment('独立门店id');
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
