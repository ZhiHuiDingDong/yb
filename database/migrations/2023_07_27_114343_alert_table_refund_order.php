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
        Schema::table('refund_order', function (Blueprint $table) {
            if (!Schema::hasColumn('refund_order', 'source')) {
                $table->integer('source')->default(0)->comment('1用户 2商户 3门店');
            }
            if (!Schema::hasColumn('refund_order', 'uniacid')) {
                $table->integer('uniacid')->default(0)->comment();
            }
            if (!Schema::hasColumn('refund_order', 'storId')) {
                $table->integer('storId')->default(0)->comment();
            }
            if (!Schema::hasColumn('refund_order', 'userId')) {
                $table->integer('userId')->default(0)->comment();
            }
            if (!Schema::hasColumn('refund_order', 'money')) {
                $table->decimal('money', 10, 2)->default(0)->comment('退款金额');
            }
            if (!Schema::hasColumn('refund_order', 'why')) {
                $table->text('why')->comment('原因');
            }
            if (!Schema::hasColumn('refund_order', 'notes')) {
                $table->text('notes')->comment('备注');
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
