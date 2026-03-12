<?php

namespace App\Services;

use App\Models\Order;
use App\Jobs\ProcessOrder;

class OrderService
{
    /**
     * Crea un pedido con estado inicial y encola su procesamiento.
     */
    public function createOrder(array $data): Order
    {
        $order = Order::create([
            'customer_name'  => $data['customer_name'],
            'customer_email' => $data['customer_email'],
            'total_amount'   => $data['total_amount'],
            'status'         => 'pending',
        ]);

        ProcessOrder::dispatch($order);

        return $order;
    }
}