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
        Schema::table('member_address', function (Blueprint $table) {
            if (!Schema::hasColumn('member_address', 'province')) {
                $table->string('province',50)->nullable()->comment('省份');
            }
            if (!Schema::hasColumn('member_address', 'city')) {
                $table->string('city',50)->nullable()->comment('市区');
            }
            if (!Schema::hasColumn('member_address', 'district')) {
                $table->string('district',50)->nullable()->comment('县级');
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
