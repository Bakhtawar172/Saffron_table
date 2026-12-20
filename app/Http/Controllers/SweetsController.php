<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SweetsController extends Controller
{
    public function __construct()
    {
        // Same tables the old site created; make sure they exist
        if (! Schema::hasTable('sweet_categories')) {
            DB::statement('CREATE TABLE IF NOT EXISTS sweet_categories(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL,sort INT DEFAULT 0,image VARCHAR(100) NULL,in_tabs TINYINT NOT NULL DEFAULT 1)');
        }
        if (! Schema::hasTable('sweet_items')) {
            DB::statement('CREATE TABLE IF NOT EXISTS sweet_items(id INT AUTO_INCREMENT PRIMARY KEY,category_id INT NOT NULL,name VARCHAR(150) NOT NULL,price DECIMAL(10,2) DEFAULT 0,image VARCHAR(100) NULL,active TINYINT NOT NULL DEFAULT 1)');
        }
        if (! Schema::hasColumn('orders', 'source')) {
            DB::statement("ALTER TABLE orders ADD COLUMN source VARCHAR(20) NOT NULL DEFAULT 'restaurant'");
        }
    }

    public function index(Request $request)
    {
        $cats = DB::table('sweet_categories')->orderBy('sort')->orderBy('id')->get();
        $items = DB::table('sweet_items')->where('active', 1)->orderBy('id')->get();
        $tabs = $cats->where('in_tabs', 1)->values();
        $first = $tabs->first()->id ?? 0;
        $start = $first;
        if ($request->query('cat') && $tabs->contains('id', (int) $request->query('cat'))) {
            $start = (int) $request->query('cat');
        }
        $second = $items->where('category_id', $first)->values()->get(2);

        return view('sweets', [
            'title' => 'House of Sweets',
            'cats' => $cats, 'items' => $items, 'tabs' => $tabs,
            'first' => $first, 'start' => $start, 'second' => $second,
            'scount' => array_sum(session('scart', [])),
        ]);
    }

    public function cart(Request $request)
    {
        $cart = session('scart', []);
        $rows = $this->rows($cart);
        // drop cart lines whose item was removed/deactivated
        $clean = array_intersect_key($cart, array_flip($rows->pluck('id')->all()));
        if ($clean !== $cart && ! session('placed')) {
            session(['scart' => $clean]);
            $cart = $clean;
        }
        $user = session('uid') ? DB::table('users')->where('id', session('uid'))->first() : null;
        if (! $user) {
            $request->session()->put('next', '/sweets/cart');
        }

        return view('sweets-cart', [
            'title' => 'Sweets Cart', 'cart' => $cart, 'rows' => $rows, 'user' => $user,
            'scount' => array_sum($cart),
        ]);
    }

    public function add(Request $request)
    {
        $id = (int) $request->input('id');
        $cart = session('scart', []);
        if (DB::table('sweet_items')->where('id', $id)->where('active', 1)->where('price', '>', 0)->exists()) {
            $cart[$id] = min(50, ($cart[$id] ?? 0) + 1);
            session(['scart' => $cart]);
        }
        if ($request->header('X-Requested-With') === 'fetch') {
            return response()->json(['ok' => 1, 'count' => array_sum($cart)]);
        }
        $cat = (int) $request->input('cat');

        return redirect('/sweets?added=1'.($cat ? '&cat='.$cat : '').'#shop');
    }

    public function set(Request $request)
    {
        $id = (int) $request->input('id');
        $q = min((int) $request->input('q'), 50);
        $cart = session('scart', []);
        if ($q > 0) {
            $cart[$id] = $q;
        } else {
            unset($cart[$id]);
        }
        session(['scart' => $cart]);

        return redirect('/sweets/cart');
    }

    public function del(Request $request)
    {
        $cart = session('scart', []);
        unset($cart[(int) $request->input('id')]);
        session(['scart' => $cart]);

        return redirect('/sweets/cart');
    }

    public function order(Request $request)
    {
        if (! session('uid')) {
            $request->session()->put('next', '/sweets/cart');
            return redirect('/login');
        }
        $data = $request->validate([
            'name' => 'required|max:100',
            'phone' => 'required|max:40',
            'order_type' => 'required|in:delivery,pickup',
            'address' => 'required_if:order_type,delivery|nullable|max:255',
            'note' => 'nullable|max:1000',
            'payment_method' => 'required|in:cod,online',
        ], [
            'name.required' => 'Please enter your name and phone number.',
            'phone.required' => 'Please enter your name and phone number.',
            'address.required_if' => 'Please enter a delivery address, or choose pickup.',
        ]);

        $cart = session('scart', []);
        $rows = $this->rows($cart);
        if ($rows->isEmpty()) {
            return redirect('/sweets/cart')->withErrors(['cart' => 'Some items in your cart are no longer available. Please review your cart.']);
        }

        $total = 0;
        $lines = [];
        foreach ($rows as $r) {
            $q = (int) $cart[$r->id];
            $total += $r->price * $q;
            $lines[] = $q.' x '.$r->name.' (Rs. '.number_format($r->price * $q).')';
        }

        $orderId = DB::table('orders')->insertGetId([
            'user_id' => session('uid'),
            'name' => trim($data['name']),
            'phone' => trim($data['phone']),
            'address' => $data['order_type'] === 'pickup' ? 'Pickup at Saffron Sweets' : trim($data['address']),
            'note' => trim($data['note'] ?? ''),
            'items' => implode("\n", $lines),
            'total' => $total,
            'item_ids' => null,
            'order_type' => $data['order_type'],
            'payment_method' => $data['payment_method'],
            'payment_status' => 'unpaid',
            'source' => 'sweets',
        ]);
        session()->forget('scart');
        if ($data['payment_method'] === 'online') {
            return redirect('/pay/'.$orderId);
        }

        return redirect('/sweets/cart')->with('placed', $orderId);
    }

    private function rows(array $cart)
    {
        return $cart
            ? DB::table('sweet_items')->where('active', 1)->where('price', '>', 0)->whereIn('id', array_keys($cart))->get()
            : collect();
    }
}
