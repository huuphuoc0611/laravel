<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrderProduct;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderProductController extends Controller
{
    public function index()
    {
        return view('admin.orderproducts.index', [
            'orderProducts' => OrderProduct::with('order', 'product')->orderBy('created_at', 'desc')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.orderproducts.create', [
            'orders' => Order::orderBy('id', 'desc')->get(),
            'products' => Product::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
        ]);

        OrderProduct::create($data);

        return redirect()->route('admin.orderproducts.index')->with('success', 'Order Product created successfully.');
    }

    public function edit(OrderProduct $orderproduct)
    {
        return view('admin.orderproducts.edit', [
            'orderProduct' => $orderproduct,
            'orders' => Order::orderBy('id', 'desc')->get(),
            'products' => Product::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, OrderProduct $orderproduct)
    {
        $data = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
        ]);

        $orderproduct->update($data);

        return redirect()->route('admin.orderproducts.index')->with('success', 'Order Product updated successfully.');
    }

    public function destroy(OrderProduct $orderproduct)
    {
        $orderproduct->delete();

        return redirect()->route('admin.orderproducts.index')->with('success', 'Order Product deleted successfully.');
    }
}
