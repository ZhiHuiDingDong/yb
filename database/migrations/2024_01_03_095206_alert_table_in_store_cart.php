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
        Schema::table('instore_cart', function (Blueprint $table) {
            if (!Schema::hasColumn('instore_cart', 'isTemp')) {
                $table->integer('isTemp')->default(0);
            }
            if (!Schema::hasColumn('instore_cart', 'tempIndex')) {
                $table->integer('tempIndex')->default(0);
            }
            if (!Schema::hasColumn('instore_cart', 'name')) {
                $table->string('name')->nullable();
            }
            if (!Schema::hasColumn('instore_cart', 'logo')) {
                $table->string('logo')->nullable();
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
        Schema::table('store_cart', function (Blueprint $table) {
            //
        });
    }
};
