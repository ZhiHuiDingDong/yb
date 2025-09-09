<?php

use App\Models\Order\OrderIndex;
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
        $list = OrderIndex::where('state', 2)->get();
        foreach ($list as $key => $order) {
            if ($order->type == 1 &&  ($order->subOrder->state == 6 || $order->subOrder->changeBeforState == 6)) {
                $order->state = 6;
            }
            if ($order->type == 2 &&  $order->subOrder->state == 2) {
                $order->state = 6;
            }
            if ($order->type == 3 &&  $order->subOrder->state == 2) {
                $order->state = 6;
            }
            $order->save();
        }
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
