<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrdersController extends Controller
{
    private const TZ = 'Asia/Karachi';

    public function index(Request $request)
    {
        if (! session('uid')) {
            $request->session()->put('next', '/my-orders'); // come back here after login
            return redirect('/login');
        }

        // Same clock as the old site, so the countdown is correct
        DB::statement("SET time_zone = '+05:00'");

        $orders = DB::table('orders as o')
            ->leftJoin('staff_members as r', 'r.id', '=', 'o.delivery_staff_id')
            ->leftJoin('staff_members as ds', 'ds.id', '=', 'o.delivery_supervisor_id')
            ->where('o.user_id', session('uid'))
            ->orderByDesc('o.id')
            ->select('o.*', 'r.name as rider_name', 'r.phone as rider_phone', 'ds.name as delivery_supervisor_name')
            ->get();

        // Dish names for the "Rate your dishes" links
        $allIds = $orders->flatMap(fn ($o) => array_filter(explode(',', (string) $o->item_ids)))->unique()->all();
        $names = $allIds ? DB::table('items')->whereIn('id', $allIds)->pluck('name', 'id') : collect();

        $orders = $orders->map(function ($o) use ($names) {
            $type = $o->order_type ?: 'delivery';
            $o->type = $type;
            $o->stage = $this->stage($o->status, $type);
            $o->labels = ['Order placed', 'Verified', 'Kitchen', 'Preparing', 'Ready',
                $type === 'pickup' ? 'Pickup' : 'On the way',
                $type === 'pickup' ? 'Collected' : 'Delivered'];
            $o->eta_iso = $o->eta_at ? Carbon::parse($o->eta_at, self::TZ)->toIso8601String() : null;
            $o->promised_iso = $o->promised_eta_at ? Carbon::parse($o->promised_eta_at, self::TZ)->toIso8601String() : null;
            $o->promised_prep_iso = $o->promised_prep_eta_at ? Carbon::parse($o->promised_prep_eta_at, self::TZ)->toIso8601String() : null;
            $o->prep_iso = $o->prep_eta_at ? Carbon::parse($o->prep_eta_at, self::TZ)->toIso8601String() : null;
            $o->created_at_pk = Carbon::parse($o->created, self::TZ);
            $o->done_at_pk = Carbon::parse($o->delivered_at ?: $o->created, self::TZ);
            $o->rate = collect(array_filter(explode(',', (string) $o->item_ids)))
                ->filter(fn ($id) => isset($names[(int) $id]))
                ->mapWithKeys(fn ($id) => [(int) $id => $names[(int) $id]]);
            return $o;
        });

        return view('orders', [
            'old' => 'http://localhost/saffron-table',
            'title' => 'Track Your Orders',
            'orders' => $orders,
        ]);
    }

    private function stage(string $status, string $type): int
    {
        if ($status === 'cancelled') {
            return -1;
        }
        $steps = ['pending', 'received', 'confirmed', 'preparing', 'ready',
            $type === 'pickup' ? 'pickup_ready' : 'out_for_delivery',
            $type === 'pickup' ? 'picked_up' : 'delivered'];
        $i = array_search($status, $steps, true);

        return $i === false ? 0 : $i;
    }
}
