<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Lấy giỏ hàng từ session
    public function getCart()
    {
        return session()->get('cart', []);
    }

    // Thêm sản phẩm vào giỏ hàng
    public function add(Request $request)
    {
        $productId = $request->input('product_id');
        $quantity = $request->input('quantity', 1);

        $product = Product::findOrFail($productId);
        
        $cart = $this->getCart();
        
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            $cart[$productId] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'desc' => $product->desc,
                'img' => $product->img,
                'quantity' => $quantity
            ];
        }

        session()->put('cart', $cart);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Sản phẩm đã được thêm vào giỏ hàng',
                'cart_count' => count($cart)
            ]);
        }

        return redirect()->back()->with('success', 'Sản phẩm đã được thêm vào giỏ hàng');
    }

    // Cập nhật số lượng sản phẩm
    public function update(Request $request, $productId)
    {
        $quantity = $request->input('quantity', 1);
        
        $cart = $this->getCart();
        
        if (isset($cart[$productId])) {
            if ($quantity <= 0) {
                unset($cart[$productId]);
            } else {
                $cart[$productId]['quantity'] = $quantity;
            }
            session()->put('cart', $cart);
        }

        return response()->json([
            'success' => true,
            'message' => 'Giỏ hàng đã được cập nhật',
            'cart' => $cart
        ]);
    }

    // Xóa sản phẩm khỏi giỏ hàng
    public function remove($productId)
    {
        $cart = $this->getCart();
        
        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->put('cart', $cart);
        }

        return response()->json([
            'success' => true,
            'message' => 'Sản phẩm đã được xóa khỏi giỏ hàng',
            'cart_count' => count($cart)
        ]);
    }

    // Xóa toàn bộ giỏ hàng
    public function clear()
    {
        session()->forget('cart');

        return response()->json([
            'success' => true,
            'message' => 'Giỏ hàng đã được xóa'
        ]);
    }

    // Xem giỏ hàng
    public function index()
    {
        $cart = $this->getCart();
        $cartItems = [];
        $total = 0;

        foreach ($cart as $item) {
            $itemTotal = $item['price'] * $item['quantity'];
            $total += $itemTotal;
            $cartItems[] = array_merge($item, ['total' => $itemTotal]);
        }

        return view('cart', [
            'cartItems' => $cartItems,
            'total' => $total,
            'cartCount' => count($cart)
        ]);
    }
}
