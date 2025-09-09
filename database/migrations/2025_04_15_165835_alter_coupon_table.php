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
            if (!Schema::hasColumn('coupon', 'userType')) {
                $table->tinyInteger('userType')->nullable()->comment('1所有人均可领取2会员可领3指定标签用户可领4指定分组用户可领');
            }
            if (!Schema::hasColumn('coupon', 'tags')) {
                $table->string('tags',50)->nullable()->comment('标签');
            }
            if (!Schema::hasColumn('coupon', 'groupId')) {
                $table->string('groupId',50)->nullable()->comment('分组');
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
