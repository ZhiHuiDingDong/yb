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
        Schema::table('core_customer', function (Blueprint $table) {
            if (!Schema::hasColumn('core_customer', 'gzh')) {
                $table->string('gzh')->nullable()->comment('公众号');
            }
            if (!Schema::hasColumn('core_customer', 'isDefault')) {
                $table->integer('isDefault')->default(0)->comment('是否默认');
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
