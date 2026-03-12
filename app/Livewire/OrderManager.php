<?php

namespace App\Livewire;

use App\Models\Order;
use App\Services\OrderService;
use Livewire\Component;

class OrderManager extends Component
{
    public $customer_name, $customer_email, $total_amount;
    public $selectedOrder = null;

    protected $rules = [
        'customer_name' => 'required|min:3',
        'customer_email' => 'required|email',
        'total_amount' => 'required|numeric|min:1',
    ];

    public function save(OrderService $orderService)
    {
        $this->validate();
        $orderService->createOrder([
            'customer_name' => $this->customer_name,
            'customer_email' => $this->customer_email,
            'total_amount' => $this->total_amount,
        ]);
        $this->reset(['customer_name', 'customer_email', 'total_amount']);
    }

    public function showOrder($id)
    {
        $this->selectedOrder = Order::find($id);
    }

    public function closeDetail()
    {
        $this->selectedOrder = null;
    }

    public function render()
    {
        return view('livewire.order-manager', [
            'orders' => Order::latest()->get()
        ]);
    }
}