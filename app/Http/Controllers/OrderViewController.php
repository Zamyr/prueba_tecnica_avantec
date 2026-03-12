<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\View\View;

class OrderViewController extends Controller
{
    public function index(): View
    {
        $orders = Order::latest()->get();
        
        return view('orders.index', compact('orders'));
    }
}
