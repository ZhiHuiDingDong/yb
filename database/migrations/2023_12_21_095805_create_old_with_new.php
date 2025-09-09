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
        Schema::create('old_with_new', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->string('title', 50)->nullable();
            $table->integer('newGiftSwitch')->default(0);
            $table->longText('partyA')->comment('甲方');
            $table->text('partyB')->comment('已方');
            $table->text('contents')->comment('规则');
            $table->timestamp('startTime')->default(0)->index('index_startTime');
            $table->timestamp('endTime')->default(0)->index('index_endTime');
            $table->text('partyAPage');
            $table->text('partyBPage');
            $table->text('shearPage');
            $table->timestamps();
        });

        Schema::create('old_with_new_party_a', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->integer('userId')->default(0)->index('index_userId');
            $table->integer('oldWithNewId')->default(0)->index('index_oldWithNewId');
            $table->integer('partyBCount')->default(0);
            $table->integer('exchangeCount')->default(0);
            $table->integer('integral')->default(0);
            $table->integer('couponCount')->default(0);
            $table->timestamps();
        });

        Schema::create('old_with_new_party_b', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->integer('partyAid')->default(0)->index('index_partyAid');
            $table->integer('userId')->default(0)->index('index_userId');
            $table->integer('oldWithNewId')->default(0)->index('index_oldWithNewId');
            $table->integer('partyBstate')->default(0);
            $table->integer('firstPayState')->default(0);
            $table->text('data');
            $table->text('partyAData');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('old_with_new');
    }
};
