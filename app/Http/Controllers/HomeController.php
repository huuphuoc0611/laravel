<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class HomeController extends Controller {
public function home()
{
    $products = Product::all();
    return view ('home', compact('products'));
}
public function category($id)
{
    $category = \App\Models\Category::find($id);
    return view ('category', compact('category'));
}
public function search(Request $request)
{
    $query = $request->query('q');
    $products = Product::when($query, function ($queryBuilder, $value) {
        $queryBuilder->where('name', 'like', "%{$value}%")
            ->orWhere('desc', 'like', "%{$value}%");
    })->get();

    return view('search', compact('products', 'query'));
}
public function product($id)
{
    $product = Product::find($id);
    return view('product', compact('product'));
}
public function cart()
{
    return view ('cart');
}
public function checkout()
{
    return view ('checkout');
}
public function login()
{
    return view ('login');
}

public function authenticate(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required|string',
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember')))
    {
        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    return back()->withErrors([
        'email' => 'Email hoặc mật khẩu không đúng.',
    ])->onlyInput('email');
}

public function logout(Request $request)
{
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('home');
}

public function register()
{
    return view('auth.register');
}

public function registerSubmit(Request $request)
{
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|confirmed|min:8',
    ]);

    $user = User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => Hash::make($data['password']),
    ]);

    Auth::login($user);

    return redirect()->route('home');
}
}

