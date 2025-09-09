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
        Schema::table('coupon', function (Blueprint $table) {
            if (!Schema::hasColumn('coupon', 'regiftSwitch')) {
                $table->integer('regiftSwitch')->nullable()->comment('转赠开关');
            }
            if (!Schema::hasColumn('coupon', 'regiftTitle')) {
                $table->string('regiftTitle')->nullable()->comment('转赠标题');
            }
            if (!Schema::hasColumn('coupon', 'regiftImage')) {
                $table->string('regiftImage')->nullable()->comment('转赠图片');
            }
            if (!Schema::hasColumn('coupon', 'verificationSwitch')) {
                $table->integer('verificationSwitch')->default(0)->comment('核销开关');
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
    }
};
