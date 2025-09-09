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
            if (!Schema::hasColumn('persion_pay_order', 'pickNo')) {
                $table->string('pickNo')->nullable();
            }
            if (!Schema::hasColumn('persion_pay_order', 'pickFix')) {
                $table->string('pickFix')->nullable();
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
