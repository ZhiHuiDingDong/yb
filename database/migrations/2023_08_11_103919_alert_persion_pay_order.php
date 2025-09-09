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
        Schema::table('persion_pay_order', function (Blueprint $table) {
            if (!Schema::hasColumn('persion_pay_order', 'payNum')) {
                $table->integer('payNum')->default(0)->comment('第几次下单');
            }
            if (!Schema::hasColumn('persion_pay_order', 'reason')) {
                $table->string('reason')->nullable()->comment('第几次下单');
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
