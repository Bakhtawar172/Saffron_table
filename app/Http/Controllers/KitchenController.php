<?php

namespace App\Http\Controllers;

use App\Support\Ops;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KitchenController extends Controller
{
    public function loginForm()
    {
        return view('ops.pin-login', ['title' => 'Kitchen Login', 'heading' => 'SAFFRON TABLE KITCHEN TEAM', 'sub' => 'Supervisor and kitchen staff access', 'placeholder' => 'Kitchen PIN', 'button' => 'OPEN KITCHEN', 'action' => url('kitchen/login'), 'err' => session('err')]);
    }

    public function login(Request $request)
    {
        if (! DB::table('kitchen_pin')->count()) {
            DB::table('kitchen_pin')->insert(['id' => 1, 'pin' => password_hash('1234', PASSWORD_DEFAULT)]);
        }
        if ((int) session('kfail', 0) >= 5) {
            return redirect('/kitchen/login')->with('err', 'Too many wrong tries. Close the browser and try again.');
        }
        $hash = DB::table('kitchen_pin')->where('id', 1)->value('pin');
        if (password_verify((string) $request->input('pin', ''), (string) $hash)) {
            $request->session()->regenerate();
            session(['kitchen' => 1, 'kfail' => 0]);

            return redirect('/kitchen');
        }
        session(['kfail' => (int) session('kfail', 0) + 1]);

        return redirect('/kitchen/login')->with('err', 'Wrong PIN');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('kitchen');

        return redirect('/kitchen/login');
    }

    public function index()
    {
        $orders = Ops::rows("SELECT o.*,c.name chef_name,s.name supervisor_name,TIMESTAMPDIFF(MINUTE,COALESCE(o.prep_started_at,o.created),NOW()) elapsed FROM orders o LEFT JOIN staff_members c ON c.id=o.kitchen_staff_id LEFT JOIN staff_members s ON s.id=o.kitchen_supervisor_id WHERE o.status IN ('confirmed','preparing','ready') ORDER BY FIELD(o.status,'confirmed','preparing','ready'),o.created ASC");
        $by = ['confirmed' => [], 'preparing' => [], 'ready' => []];
        foreach ($orders as $o) {
            $by[$o['status']][] = $o;
        }

        return view('ops.kitchen', [
            'by' => $by,
            'stats' => Ops::row("SELECT COUNT(*) total FROM orders WHERE DATE(created)=CURDATE()"),
            'chefs' => Ops::staff('chef'),
            'sups' => Ops::staff('kitchen_supervisor'),
            'err' => session('err'),
            'readyToday' => (int) Ops::value("SELECT COUNT(*) FROM orders WHERE promised_prep_eta_at IS NOT NULL AND DATE(ready_at)=CURDATE()"),
            'lateToday' => (int) Ops::value("SELECT COUNT(*) FROM orders WHERE promised_prep_eta_at IS NOT NULL AND DATE(ready_at)=CURDATE() AND kitchen_late_minutes>0"),
            'overdueNow' => (int) Ops::value("SELECT COUNT(*) FROM orders WHERE status IN ('confirmed','preparing') AND promised_prep_eta_at IS NOT NULL AND promised_prep_eta_at<NOW()"),
        ]);
    }

    public function post(Request $request)
    {
        $id = (int) $request->input('id', 0);
        $action = (string) $request->input('action', '');

        if ($action === 'assign') {
            $chef = (int) $request->input('chef', 0);
            $sup = (int) $request->input('supervisor', 0);
            $hasPromise = (bool) Ops::value('SELECT promised_prep_eta_at FROM orders WHERE id=?', [$id]);
            if ($hasPromise) {
                // Promise already locked: only the staff can change here.
                DB::update("UPDATE orders SET kitchen_staff_id=?,kitchen_supervisor_id=? WHERE id=? AND status IN ('confirmed','preparing')", [$chef ?: null, $sup ?: null, $id]);
            } else {
                $eta = max(5, min(180, (int) $request->input('prep_eta', 25)));
                // First target is LOCKED as the kitchen's promise (promised_prep_eta_at).
                DB::update("UPDATE orders SET kitchen_staff_id=?,kitchen_supervisor_id=?,prep_eta_at=DATE_ADD(NOW(),INTERVAL ? MINUTE),promised_prep_eta_at=DATE_ADD(NOW(),INTERVAL ? MINUTE) WHERE id=? AND status IN ('confirmed','preparing')", [$chef ?: null, $sup ?: null, $eta, $eta, $id]);
            }
            Ops::event($id, 'Kitchen staff assigned', 'Chef ID '.$chef.', supervisor ID '.$sup);
        }
        if ($action === 'prep_revise') {
            // Changing the target needs a reason. The promised kitchen time is NOT changed.
            $reason = trim((string) $request->input('reason', ''));
            if ($reason === '') {
                return redirect('/kitchen')->with('err', 'Please write a reason before changing the preparation time.');
            }
            $eta = max(1, min(180, (int) $request->input('prep_eta', 10)));
            DB::update("UPDATE orders SET prep_eta_at=DATE_ADD(NOW(),INTERVAL ? MINUTE),kitchen_late_reason=? WHERE id=? AND status IN ('confirmed','preparing')", [$eta, mb_substr($reason, 0, 255), $id]);
            Ops::event($id, 'Kitchen preparation target revised', $eta.' min from now. Reason: '.$reason);
        }
        if ($action === 'start') {
            DB::update("UPDATE orders SET status='preparing',prep_started_at=NOW(),prep_eta_at=COALESCE(prep_eta_at,DATE_ADD(NOW(),INTERVAL 25 MINUTE)),promised_prep_eta_at=COALESCE(promised_prep_eta_at,prep_eta_at) WHERE id=? AND status='confirmed'", [$id]);
            Ops::event($id, 'Preparation started');
        }
        if ($action === 'ready') {
            $done = DB::update("UPDATE orders SET status='ready',ready_at=NOW(),
                kitchen_late_minutes=CASE WHEN promised_prep_eta_at IS NULL THEN 0
                    ELSE GREATEST(0,CEIL(TIMESTAMPDIFF(SECOND,promised_prep_eta_at,NOW())/60)) END
                WHERE id=? AND status='preparing'", [$id]);
            if ($done) {
                $late = (int) Ops::value('SELECT kitchen_late_minutes FROM orders WHERE id=?', [$id]);
                [$level, $amount] = Ops::kitchenLateness($late);
                DB::update('UPDATE orders SET kitchen_late_level=?,kitchen_penalty_amount=?,kitchen_penalty_status=? WHERE id=?',
                    [$level, $amount, $amount ? 'pending' : null, $id]);
                Ops::event($id, 'Kitchen marked order ready', $late > 0 ? "Kitchen late by $late min ($level). Returned to Admin for handover approval" : 'On time. Returned to Admin for handover approval');
            }
        }

        return redirect('/kitchen');
    }
}
