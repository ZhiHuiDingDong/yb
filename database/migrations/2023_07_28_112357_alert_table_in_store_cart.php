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
            if (!Schema::hasColumn('instore_cart', 'notes')) {
                $table->text('notes')->nullable()->comment('备注');
            }
            if (!Schema::hasColumn('instore_cart', 'reason')) {
                $table->text('reason')->nullable()->comment('原因');
            }
            if (!Schema::hasColumn('instore_cart', 'adminId')) {
                $table->integer('adminId')->default(0)->comment('操作人');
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
