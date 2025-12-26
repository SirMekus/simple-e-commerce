<?php

namespace App\Jobs;

use App\Models\Order;
use App\Mail\DailySalesReportMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendDailySalesReportJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $orders = Order::whereDate('created_at', today())
            ->with('items')
            ->get();

        Mail::to(config("mail.admin"))
            ->send(new DailySalesReportMail($orders));
    }
}
