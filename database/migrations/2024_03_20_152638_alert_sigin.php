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
        Schema::table('sign_in', function (Blueprint $table) {
            if (!Schema::hasColumn('sign_in', 'storeId')) {
                $table->integer('storeId')->default(0)->index('index_storeId')->comment('独立门店id');
            }
        });
        Schema::table('member_signIn', function (Blueprint $table) {
            if (!Schema::hasColumn('member_signIn', 'storeId')) {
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
