<?php

use App\Models\Mini\MiniPath;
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
        MiniPath::updateOrCreate(['type' => "queuingUp"], [
            'type' => "queuingUp",
            'name' => "排队取号",
            'path' => "pages/my/lineup/pdxq"
        ]);
        MiniPath::updateOrCreate(['type' => "storeWifi"], [
            'type' => "storeWifi",
            'name' => "门店wifi",
            'path' => "pages/other/wifi"
        ]);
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
