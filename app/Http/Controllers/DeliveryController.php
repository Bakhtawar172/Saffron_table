<?php

namespace App\Http\Controllers;

use App\Support\Ops;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DeliveryController extends Controller
{
    public function loginForm()
    {
        return view('ops.pin-login', ['title' => 'Delivery Login', 'heading' => 'DELIVERY', 'sub' => '', 'placeholder' => 'Delivery PIN', 'button' => 'OPEN DELIVERY', 'action' => url('delivery/login'), 'err' => session('err')]);
    }

    public function login(Request $request)
    {
        if (! DB::table('delivery_pin')->count()) {
            DB::table('delivery_pin')->insert(['id' => 1, 'pin' => password_hash('5678', PASSWORD_DEFAULT)]);
        }
        if ((int) session('dfail', 0) >= 5) {
            return redirect('/delivery/login')->with('err', 'Too many wrong tries. Close the browser and try again.');
        }
        $hash = DB::table('delivery_pin')->where('id', 1)->value('pin');
        if (password_verify((string) $request->input('pin', ''), (string) $hash)) {
            $request->session()->regenerate();
            session(['delivery' => 1, 'dfail' => 0]);

            return redirect('/delivery');
        }
        session(['dfail' => (int) session('dfail', 0) + 1]);

        return redirect('/delivery/login')->with('err', 'Wrong PIN');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('delivery');

        return redirect('/delivery/login');
    }

    public function index()
    {
        $active = Ops::rows("SELECT o.*,r.name rider_name,s.name supervisor_name FROM orders o LEFT JOIN staff_members r ON r.id=o.delivery_staff_id LEFT JOIN staff_members s ON s.id=o.delivery_supervisor_id WHERE o.status='out_for_delivery' AND o.order_type='delivery' ORDER BY o.dispatched_at ASC,o.id ASC");

        return view('ops.delivery', [
            'active' => $active,
            'riders' => Ops::staff('rider'),
            'sups' => Ops::staff('delivery_supervisor'),
            'today' => (int) Ops::value("SELECT COUNT(*) FROM orders WHERE order_type='delivery' AND DATE(created)=CURDATE()"),
            'done' => (int) Ops::value("SELECT COUNT(*) FROM orders WHERE status='delivered' AND DATE(delivered_at)=CURDATE()"),
            'unassigned' => (int) Ops::value("SELECT COUNT(*) FROM orders WHERE status='out_for_delivery' AND order_type='delivery' AND (delivery_staff_id IS NULL OR eta_at IS NULL)"),
            'etaAvg' => (int) Ops::value("SELECT COALESCE(ROUND(AVG(TIMESTAMPDIFF(MINUTE,dispatched_at,eta_at))),0) FROM orders WHERE DATE(dispatched_at)=CURDATE() AND dispatched_at IS NOT NULL AND eta_at IS NOT NULL"),
            'lateToday' => Ops::rows("SELECT r.name,COUNT(*) delivered,SUM(o.late_minutes>0) late FROM orders o JOIN staff_members r ON r.id=o.delivery_staff_id WHERE o.status='delivered' AND DATE(o.delivered_at)=CURDATE() GROUP BY r.id,r.name ORDER BY late DESC,r.name"),
            'err' => session('err'),
            'recent' => Ops::rows("SELECT id,name,phone,total,delivered_at FROM orders WHERE status='delivered' AND DATE(delivered_at)=CURDATE() ORDER BY delivered_at DESC LIMIT 8"),
        ]);
    }

    public function post(Request $request)
    {
        $id = (int) $request->input('id', 0);
        $action = (string) $request->input('action', '');

        if ($action === 'dispatch') {
            // First dispatch: this also LOCKS the promised time (never changed afterwards).
            $mins = max(5, min(180, (int) $request->input('eta', 20)));
            $rider = (int) $request->input('rider', 0);
            $sup = (int) $request->input('supervisor', 0);
            DB::update("UPDATE orders SET eta_at=DATE_ADD(NOW(),INTERVAL ? MINUTE),
                promised_eta_at=COALESCE(promised_eta_at,DATE_ADD(NOW(),INTERVAL ? MINUTE)),
                delivery_staff_id=?,delivery_supervisor_id=?,dispatched_at=COALESCE(dispatched_at,NOW())
                WHERE id=? AND status='out_for_delivery'", [$mins, $mins, $rider ?: null, $sup ?: null, $id]);
            Ops::event($id, 'Delivery dispatched', 'Promised in '.$mins.' minutes; rider ID '.$rider);
        } elseif ($action === 'assign') {
            // Change rider / supervisor only. Time is not touched.
            $rider = (int) $request->input('rider', 0);
            $sup = (int) $request->input('supervisor', 0);
            DB::update("UPDATE orders SET delivery_staff_id=?,delivery_supervisor_id=? WHERE id=? AND status='out_for_delivery'", [$rider ?: null, $sup ?: null, $id]);
            Ops::event($id, 'Delivery rider / supervisor changed', 'Rider ID '.$rider.', supervisor ID '.$sup);
        } elseif ($action === 'eta') {
            // Revising the customer ETA needs a reason. promised_eta_at is NOT changed.
            $reason = trim((string) $request->input('reason', ''));
            if ($reason === '') {
                return redirect('/delivery')->with('err', 'Please write a reason before changing the arrival time.');
            }
            $mins = max(1, min(180, (int) $request->input('eta', 20)));
            DB::update("UPDATE orders SET eta_at=DATE_ADD(NOW(),INTERVAL ? MINUTE),late_reason=? WHERE id=? AND status='out_for_delivery'", [$mins, mb_substr($reason, 0, 255), $id]);
            Ops::event($id, 'Delivery ETA revised', $mins.' min remaining. Reason: '.$reason);
        } elseif ($action === 'delivered') {
            $done = DB::update("UPDATE orders SET status='delivered',delivered_at=NOW(),
                late_minutes=CASE WHEN promised_eta_at IS NULL THEN 0
                    ELSE GREATEST(0,CEIL(TIMESTAMPDIFF(SECOND,promised_eta_at,NOW())/60)) END
                WHERE id=? AND status='out_for_delivery'", [$id]);
            if ($done) {
                $hasPromise = (bool) Ops::value('SELECT promised_eta_at FROM orders WHERE id=?', [$id]);
                $late = (int) Ops::value('SELECT late_minutes FROM orders WHERE id=?', [$id]);
                [$level, $amount] = Ops::lateness($late);
                if (! $hasPromise) {
                    $level = 'no_eta';
                }
                DB::update('UPDATE orders SET late_level=?,penalty_amount=?,penalty_status=? WHERE id=?',
                    [$level, $amount, $amount ? 'pending' : null, $id]);
                Ops::event($id, 'Order delivered', $hasPromise ? "Late by $late min ($level)" : 'No promised ETA was set');
            }
        }

        return redirect('/delivery');
    }
}
