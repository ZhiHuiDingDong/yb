<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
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
        Schema::table('member', function (Blueprint $table) {
            if (Schema::hasColumn('member', 'mobile')) {
                $table->string('mobile')->nullable()->comment('手机号')->fulltext('index_mobile')->change();
            }
            if (Schema::hasColumn('member', 'realname')) {
                $table->string('realname')->nullable()->comment('真实姓名')->fulltext('index_realname')->change();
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
