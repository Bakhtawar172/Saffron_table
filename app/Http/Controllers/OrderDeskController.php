<?php

namespace App\Http\Controllers;

use App\Support\Ops;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderDeskController extends Controller
{
    public function index()
    {
        return view('ops.desk', [
            'staff' => Ops::staff('order_taker'),
            'supervisors' => Ops::staff('order_taking_supervisor'),
            'rows' => Ops::rows("SELECT o.*,s.name taker_name,sp.name supervisor_name FROM orders o LEFT JOIN staff_members s ON s.id=o.order_taker_id LEFT JOIN staff_members sp ON sp.id=o.order_taking_supervisor_id WHERE o.status IN ('pending','received') ORDER BY FIELD(o.status,'pending','received'),o.created ASC"),
            'pending' => (int) Ops::value("SELECT COUNT(*) FROM orders WHERE status='pending'"),
            'verified' => (int) Ops::value("SELECT COUNT(*) FROM orders WHERE status='received'"),
            'today' => (int) Ops::value("SELECT COUNT(*) FROM orders WHERE DATE(created)=CURDATE()"),
            'sales' => (float) Ops::value("SELECT COALESCE(SUM(total),0) FROM orders WHERE DATE(created)=CURDATE() AND status<>'cancelled'"),
        ]);
    }

    public function post(Request $request)
    {
        $id = (int) $request->input('id', 0);
        $action = (string) $request->input('action', '');
        $who = (int) $request->input('order_taker', 0);
        $sup = (int) $request->input('supervisor', 0);

        if ($action === 'assign') {
            DB::update("UPDATE orders SET order_taker_id=?,order_taking_supervisor_id=? WHERE id=? AND status IN ('pending','received')", [$who ?: null, $sup ?: null, $id]);
            Ops::event($id, 'Order-taking team assigned', 'Operator ID '.$who.', supervisor ID '.$sup);
        } elseif ($action === 'verify') {
            DB::update("UPDATE orders SET status='received',accepted_at=NOW(),order_taker_id=COALESCE(?,order_taker_id),order_taking_supervisor_id=COALESCE(?,order_taking_supervisor_id) WHERE id=? AND status='pending'", [$who ?: null, $sup ?: null, $id]);
            Ops::event($id, 'Order verified by order-taking desk', 'Forwarded to Admin for review');
        }

        return redirect('/order-taken');
    }
}
