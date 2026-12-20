<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = session('cart', []);
        $user = session('uid') ? DB::table('users')->where('id', session('uid'))->first() : null;
        if (! $user) {
            $request->session()->put('next', '/cart'); // come back here after login
        }

        return view('cart', [
            'old' => 'http://localhost/saffron-table',
            'title' => 'Cart',
            'cart' => $cart,
            'rows' => $this->rows($cart),
            'user' => $user,
        ]);
    }

    public function add(Request $request)
    {
        $id = (int) $request->input('id');
        abort_unless(DB::table('items')->where('id', $id)->where('active', 1)->exists(), 404);
        $cart = session('cart', []);
        $cart[$id] = min(($cart[$id] ?? 0) + 1, 50);
        session(['cart' => $cart]);

        return back()->with('added', true);
    }

    public function update(Request $request)
    {
        $id = (int) $request->input('id');
        $qty = min((int) $request->input('q'), 50);
        $cart = session('cart', []);
        if ($qty > 0) {
            $cart[$id] = $qty;
        } else {
            unset($cart[$id]);
        }
        session(['cart' => $cart]);

        return redirect('/cart');
    }

    public function order(Request $request)
    {
        if (! session('uid')) {
            return redirect('/login');
        }

        $data = $request->validate([
            'name' => 'required|max:100',
            'phone' => 'required|max:40',
            'order_type' => 'required|in:delivery,pickup',
            'address' => 'required_if:order_type,delivery|nullable|max:255',
            'note' => 'nullable|max:1000',
            'payment_method' => 'required|in:cod,online', 
        ]);

        $cart = session('cart', []);
        $rows = $this->rows($cart);
        if ($rows->isEmpty()) {
            return redirect('/cart');
        }

        $total = 0;
        $lines = [];
        foreach ($rows as $r) {
            $q = $cart[$r->id];
            $total += $r->price * $q;
            $lines[] = $q.' x '.$r->name.' (Rs. '.number_format($r->price * $q).')';
        }

        $orderId = DB::table('orders')->insertGetId([
            'user_id' => session('uid'),
            'name' => $data['name'],
            'phone' => $data['phone'],
            'address' => $data['order_type'] === 'pickup' ? 'Pickup at restaurant' : $data['address'],
            'note' => $data['note'] ?? '',
            'items' => implode("\n", $lines),
            'total' => $total,
            'item_ids' => $rows->pluck('id')->implode(','),
            'order_type' => $data['order_type'],
            'payment_method' => $data['payment_method'],
            'payment_status' => 'unpaid',
        ]);
        session()->forget('cart');

        return redirect('/cart')->with('placed', $orderId);
    }

    private function rows(array $cart)
    {
        return DB::table('items')->where('active', 1)->whereIn('id', array_keys($cart))->get();
    }
}
