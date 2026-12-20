<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    // Orders the logged-in customer may pay for: their own, online method only.
    private function myOrder(int $id)
    {
        return DB::table('orders')
            ->where('id', $id)
            ->where('user_id', session('uid'))
            ->where('payment_method', 'online')
            ->first();
    }

    public function show($id)
    {
        if (! session('uid')) {
            return redirect('/login');
        }
        $order = $this->myOrder((int) $id);
        abort_unless($order, 404);

        return view('pay', ['title' => 'Payment', 'order' => $order]);
    }

    public function submit(Request $request, $id)
    {
        if (! session('uid')) {
            return redirect('/login');
        }
        $order = $this->myOrder((int) $id);
        abort_unless($order, 404);

        // Only allow (re)submitting while unpaid or after a rejected attempt.
        if (! in_array($order->payment_status, ['unpaid', 'rejected'], true) || $order->status === 'cancelled') {
            return redirect('/my-orders');
        }

        $data = $request->validate([
            'payment_ref' => 'required|string|min:6|max:60',
        ], [
            'payment_ref.required' => 'Please enter the transaction ID from your payment receipt.',
            'payment_ref.min' => 'That transaction ID looks too short. Please check your receipt.',
        ]);

        DB::table('orders')->where('id', $order->id)->update([
            'payment_ref' => trim($data['payment_ref']),
            'payment_status' => 'submitted',
        ]);

        return redirect('/my-orders');
    }
}