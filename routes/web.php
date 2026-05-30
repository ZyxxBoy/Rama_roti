<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Product;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;

Route::get('/', function () {
    return view('home');
});

Route::get('/katalog', function () {
    $products = Product::all();
    return view('katalog', compact('products'));
});

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/login', function (Request $request) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        return back()->with('error', 'Email atau password salah.');
    });

    Route::get('/register', function () {
        return view('auth.register');
    });

    Route::post('/register', function (Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect('/');
    });
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
});

// Protected Shopping Routes
Route::middleware('auth')->group(function () {
    // Keranjang
    Route::get('/cart', function () {
        $user_id = Auth::id();
        $carts = Cart::with('product')->where('user_id', $user_id)->get();
        return view('cart', compact('carts'));
    });

    Route::post('/cart/add', function (Request $request) {
        $user_id = Auth::id();
        $product_id = $request->product_id;
        
        $cart = Cart::where('user_id', $user_id)->where('product_id', $product_id)->first();
        
        if ($cart) {
            $cart->increment('quantity');
        } else {
            Cart::create([
                'user_id' => $user_id,
                'product_id' => $product_id,
                'quantity' => 1
            ]);
        }
        
        return redirect('/cart');
    });

    Route::put('/cart/update/{id}', function (Request $request, $id) {
        $cart = Cart::where('user_id', Auth::id())->where('id', $id)->first();
        if ($cart) {
            $cart->update(['quantity' => $request->quantity]);
        }
        return redirect('/cart');
    });

    Route::delete('/cart/delete/{id}', function ($id) {
        Cart::where('user_id', Auth::id())->where('id', $id)->delete();
        return redirect('/cart');
    });

    // Checkout & Order
    Route::get('/checkout', function () {
        $user_id = Auth::id();
        $carts = Cart::with('product')->where('user_id', $user_id)->get();
        
        if ($carts->isEmpty()) {
            return redirect('/katalog');
        }
        
        return view('checkout', compact('carts'));
    });

    Route::post('/order', function (Request $request) {
        $user_id = Auth::id();
        $carts = Cart::with('product')->where('user_id', $user_id)->get();
        
        if ($carts->isEmpty()) {
            return redirect('/katalog');
        }
        
        $total_price = 0;
        foreach ($carts as $cart) {
            $total_price += $cart->product->price * $cart->quantity;
        }
        
        // Create order
        $order = Order::create([
            'user_id' => $user_id,
            'total_price' => $total_price,
            'status' => 'pending'
        ]);
        
        // Create order items
        foreach ($carts as $cart) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $cart->product_id,
                'quantity' => $cart->quantity,
                'price' => $cart->product->price
            ]);
        }
        
        // Clear carts
        Cart::where('user_id', $user_id)->delete();
        
        return redirect('/nota/' . $order->id);
    });

    Route::get('/nota/{id}', function ($id) {
        $order = Order::with('items.product')->where('user_id', Auth::id())->findOrFail($id);
        return view('nota', compact('order'));
    });
});
