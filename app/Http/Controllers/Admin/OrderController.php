<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $this->authorizeAdmin();

        $orders = Order::paginate(5);

        return view('admin.order.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $this->authorizeAdmin();

        return view('admin.order.show', compact('order'));
    }

    protected function authorizeAdmin()
    {
        $user = auth()->user();
        if ( !$user || $user->role->name == 'user' )
        {
            abort(403,'شما اجازه دسترسی به این صفحه را ندارید');
        }
    }
}
