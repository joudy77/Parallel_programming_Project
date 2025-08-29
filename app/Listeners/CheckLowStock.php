<?php

namespace App\Listeners;

use App\Events\StockUpdated;
use App\Jobs\SendLowStockNotificationJob;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class CheckLowStock
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    
    public function handle(StockUpdated $event)
    {
        $item = $event->item;

        if ($item->quantity <= 5) {
            dispatch(new SendLowStockNotificationJob($item));
        }
    }
}
