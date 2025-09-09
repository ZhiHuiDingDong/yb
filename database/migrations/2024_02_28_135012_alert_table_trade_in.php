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
        Schema::table('tradeIn_goods', function (Blueprint $table) {
            if (!Schema::hasColumn('tradeIn_goods', 'name')) {
                $table->string('name')->nullable();
            }
            if (!Schema::hasColumn('tradeIn_goods', 'logo')) {
                $table->string('logo')->nullable();
            }
            if (!Schema::hasColumn('tradeIn_goods', 'spec')) {
                $table->string('spec')->nullable();
            }
            if (!Schema::hasColumn('tradeIn_goods', 'price')) {
                $table->decimal('price', 10, 2)->default(0);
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
