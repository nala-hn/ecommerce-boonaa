<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use Midtrans;

class ReconcilePendingOrders extends Command
{
    protected $signature = 'reconcile:pending-orders';
    protected $description = 'Reconcile pending orders with Midtrans transaction status';

    public function __construct()
    {
        parent::__construct();
        // Set Midtrans configuration
        Midtrans\Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Midtrans\Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
    }

    public function handle()
    {
        $this->info('Starting reconciliation of pending orders...');

        $pendingOrders = Order::where('payment_status', 'pending')->get();

        if ($pendingOrders->isEmpty()) {
            $this->info('No pending orders to reconcile.');
            return;
        }

        foreach ($pendingOrders as $order) {
            if (!$order->midtrans_order_id) {
                continue;
            }

            try {
                $status = Midtrans\Transaction::status($order->midtrans_order_id);

                if (in_array($status->transaction_status, ['capture', 'settlement'])) {
                    $order->payment_status = 'paid';
                    $order->save();
                    $this->info("Order #{$order->id} reconciled. Status updated to paid.");
                }
            } catch (\Exception $e) {
                $this->error("Could not check status for order #{$order->id}: " . $e->getMessage());
            }
        }

        $this->info('Reconciliation complete.');
    }
}