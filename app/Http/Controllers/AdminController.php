<?php

namespace App\Http\Controllers;

use App\Support\Cms;
use App\Support\Notify;
use App\Support\Ops;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    private array $T = [
        'items' => ['Menu Items', ['name' => 'text', 'category_id' => 'cat', 'price' => 'num', 'description' => 'area', 'image' => 'file', 'trending' => 'check', 'active' => 'check'], ['name', 'price']],
        'categories' => ['Categories', ['name' => 'text', 'sort' => 'num'], ['name', 'sort']],
        'locations' => ['Locations', ['name' => 'text', 'address' => 'text', 'phone' => 'text', 'map_url' => 'text', 'image' => 'file'], ['name', 'address']],
        'sweet_categories' => ['Sweet Categories', ['name' => 'text', 'sort' => 'num', 'image' => 'file', 'in_tabs' => 'check'], ['name', 'sort']],
        'slides' => ['Homepage Slideshow', ['image' => 'file', 'title' => 'text', 'subtitle' => 'text', 'button_text' => 'text', 'button_url' => 'text', 'sort' => 'num', 'active' => 'check'], ['title', 'sort', 'active']],
        'blocks' => ['Text Blocks (add text anywhere)', ['title' => 'text', 'body' => 'rich', 'page' => 'sel:home|menu|locations|reserve|contact', 'position' => 'sel:top|after_story|after_trending|after_locations|bottom', 'align' => 'sel:left|center|right', 'style' => 'sel:plain|light|dark|gold', 'sort' => 'num', 'active' => 'check'], ['title', 'page', 'position', 'active']],
        'banners' => ['Homepage Banners', ['title' => 'text', 'button_text' => 'text', 'link' => 'text', 'image' => 'file', 'sort' => 'num', 'active' => 'check'], ['title', 'link', 'sort', 'active']],
        'faqs' => ['FAQ Questions', ['question' => 'text', 'answer' => 'rich', 'sort' => 'num', 'active' => 'check'], ['question', 'sort', 'active']],
        'sweet_items' => ['Sweet Items', ['name' => 'text', 'category_id' => 'scat', 'price' => 'num', 'image' => 'file', 'active' => 'check'], ['name', 'price']],
    ];

    // ---------- login / logout ----------
    public function loginForm()
    {
        return view('admin.login', ['err' => session('err')]);
    }

    public function login(Request $request)
    {
        if (DB::table('admins')->count() == 0) {
            DB::table('admins')->insert(['username' => 'admin', 'password' => password_hash('admin123', PASSWORD_DEFAULT)]);
        }
        $a = DB::table('admins')->where('username', (string) $request->input('u'))->first();
        if ($a && password_verify((string) $request->input('p'), $a->password)) {
            $request->session()->regenerate();
            session(['admin' => $a->id]);

            return redirect('/admin');
        }

        return redirect('/admin/login')->with('err', 'Wrong username or password');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['admin', 'kitchen', 'delivery']);

        return redirect('/admin/login');
    }

    // ---------- dashboard ----------
    public function dashboard()
    {
        $n = fn ($sql) => (int) Ops::value($sql);
        $today = $n("SELECT COUNT(*) FROM orders WHERE DATE(created)=CURDATE()");
        $sales = (float) Ops::value("SELECT COALESCE(SUM(total),0) FROM orders WHERE DATE(created)=CURDATE() AND status<>'cancelled'");

        return view('admin.dashboard', [
            'today' => $today, 'sales' => $sales,
            'pending' => $n("SELECT COUNT(*) FROM orders WHERE status IN ('pending','received')"),
            'kitchen' => $n("SELECT COUNT(*) FROM orders WHERE status IN ('confirmed','preparing')"),
            'ready' => $n("SELECT COUNT(*) FROM orders WHERE status IN ('ready','pickup_ready')"),
            'delivery' => $n("SELECT COUNT(*) FROM orders WHERE status='out_for_delivery'"),
            'done' => $n("SELECT COUNT(*) FROM orders WHERE status IN ('delivered','picked_up') AND DATE(created)=CURDATE()"),
            'cancelled' => $n("SELECT COUNT(*) FROM orders WHERE status='cancelled' AND DATE(created)=CURDATE()"),
            'weekSales' => (float) Ops::value("SELECT COALESCE(SUM(total),0) FROM orders WHERE created>=DATE_SUB(CURDATE(),INTERVAL 6 DAY) AND status<>'cancelled'"),
            'weekOrders' => $n("SELECT COUNT(*) FROM orders WHERE created>=DATE_SUB(CURDATE(),INTERVAL 6 DAY)"),
            'avgOrder' => $today ? $sales / $today : 0,
            'menuItems' => $n("SELECT COUNT(*) FROM items WHERE active=1"),
            'customers' => $n("SELECT COUNT(*) FROM users"),
            'recent' => Ops::rows("SELECT id,name,order_type,total,status,created FROM orders ORDER BY id DESC LIMIT 10"),
            'deliveredToday' => $n("SELECT COUNT(*) FROM orders WHERE status='delivered' AND promised_eta_at IS NOT NULL AND DATE(delivered_at)=CURDATE()"),
            'lateDelToday' => $n("SELECT COUNT(*) FROM orders WHERE status='delivered' AND promised_eta_at IS NOT NULL AND DATE(delivered_at)=CURDATE() AND late_minutes>0"),
            'lateKitToday' => $n("SELECT COUNT(*) FROM orders WHERE promised_prep_eta_at IS NOT NULL AND DATE(ready_at)=CURDATE() AND kitchen_late_minutes>0"),
            'penPending' => $n("SELECT COALESCE(SUM(penalty_status='pending'),0)+COALESCE(SUM(kitchen_penalty_status='pending'),0) FROM orders"),
        ]);
    }

    // ---------- CRUD (menu items, categories, locations, sweets) ----------
    public function crud(Request $request)
    {
        $t = $request->query('t', 'items');
        abort_unless(isset($this->T[$t]), 404);
        [$ttl, $F, $cols] = $this->T[$t];
        $id = (int) $request->query('id', 0);

        $data = ['t' => $t, 'ttl' => $ttl, 'F' => $F, 'cols' => $cols, 'id' => $id];
        if ($request->has('new') || $id) {
            $data['r'] = $id ? (Ops::row("SELECT * FROM $t WHERE id=?", [$id]) ?: []) : [];
            $data['cats'] = Ops::rows('SELECT id,name FROM categories ORDER BY sort');
            $data['scats'] = Ops::rows('SELECT id,name FROM sweet_categories ORDER BY sort');
            $data['mode'] = 'form';
        } else {
            $data['rows'] = Ops::rows("SELECT * FROM $t ORDER BY ".(isset($F['sort']) && in_array($t, ['slides', 'blocks', 'banners', 'faqs'], true) ? 'sort, id' : 'id DESC'));
            $data['mode'] = 'list';
        }

        return view('admin.crud', $data);
    }

    public function crudSave(Request $request)
    {
        $t = $request->query('t', 'items');
        abort_unless(isset($this->T[$t]), 404);
        [, $F] = $this->T[$t];
        $id = (int) $request->query('id', 0);

        if ($request->has('del')) {
            DB::table($t)->where('id', (int) $request->input('del'))->delete();

            return redirect("/admin/crud?t=$t");
        }

        $v = [];
        foreach ($F as $k => $ty) {
            if ($ty === 'file') {
                $v[$k] = (string) $request->input('old_'.$k, '');
                $f = $request->file($k);
                if ($f && $f->isValid()) {
                    $x = strtolower($f->getClientOriginalExtension());
                    if (in_array($x, ['jpg', 'jpeg', 'png', 'webp'])) {
                        $n = bin2hex(random_bytes(8)).'.'.$x;
                        $f->move(public_path('uploads'), $n);
                        $v[$k] = $n;
                    }
                }
            } elseif ($ty === 'rich') {
                $v[$k] = Cms::clean((string) $request->input($k, ''));
            } elseif (str_starts_with($ty, 'sel:')) {
                $opts = explode('|', substr($ty, 4));
                $v[$k] = in_array($request->input($k), $opts, true) ? $request->input($k) : $opts[0];
            } elseif ($ty === 'check') {
                $v[$k] = $request->has($k) ? 1 : 0;
            } elseif ($ty === 'num') {
                $v[$k] = (float) $request->input($k, 0);
            } else {
                $v[$k] = trim((string) $request->input($k, ''));
            }
        }
        if ($id) {
            DB::table($t)->where('id', $id)->update($v);
        } else {
            DB::table($t)->insert($v);
        }

        return redirect("/admin/crud?t=$t")->with('msg', 'Saved. The website is updated.');
    }

    // ---------- inbox (orders, customers, reviews, reservations, messages) ----------
    private function inboxTable(Request $request): string
    {
        $t = $request->query('t');

        return in_array($t, ['messages', 'orders', 'users', 'reviews'], true) ? $t : 'reservations';
    }

    public function inbox(Request $request)
    {
        $t = $this->inboxTable($request);
        if ($t === 'orders') {
            return view('admin.orders', ['rows' => Ops::rows('SELECT o.*, r.name AS rider_name, r.phone AS rider_phone, TIMESTAMPDIFF(SECOND, NOW(), o.eta_at) AS eta_left, TIMESTAMPDIFF(SECOND, NOW(), o.prep_eta_at) AS prep_left FROM orders o LEFT JOIN staff_members r ON r.id = o.delivery_staff_id ORDER BY o.id DESC')]);
        }
        if ($t === 'reservations') {
            $rows = Ops::rows('SELECT * FROM reservations ORDER BY id DESC');
            foreach ($rows as &$r) {
                $r['wa_confirmed'] = Notify::whatsappLink($r, 'confirmed');
                $r['wa_cancelled'] = Notify::whatsappLink($r, 'cancelled');
                $r['sms_confirmed'] = Notify::smsLink($r, 'confirmed');
                $r['sms_cancelled'] = Notify::smsLink($r, 'cancelled');
            }
            unset($r);

            return view('admin.reservations', ['rows' => $rows]);
        }
        $q = [
            'users' => 'SELECT id,name,email,phone,created FROM users ORDER BY id DESC',
            'reviews' => 'SELECT r.id,i.name AS dish,u.name AS customer,r.rating,r.comment,r.created FROM reviews r LEFT JOIN items i ON i.id=r.item_id LEFT JOIN users u ON u.id=r.user_id ORDER BY r.id DESC',
        ][$t] ?? "SELECT * FROM $t ORDER BY id DESC";

        return view('admin.inbox', ['t' => $t, 'rows' => Ops::rows($q)]);
    }

    public function inboxPost(Request $request)
    {
        $t = $this->inboxTable($request);
        if ($request->has('del')) {
            DB::table($t)->where('id', (int) $request->input('del'))->delete();
        }
        if ($t === 'orders' && $request->has('action')) {
            $id = (int) $request->input('id');
            $a = $request->input('action');
            $o = DB::table('orders');
            match ($a) {
                'send_kitchen' => DB::table('orders')->where('id', $id)->where('status', 'received')
                    ->where(fn ($q) => $q->where('payment_method', 'cod')->orWhere('payment_status', 'paid'))
                    ->update(['status' => 'confirmed']),
                'extend_eta' => DB::table('orders')->where('id', $id)->where('status', 'out_for_delivery')
                    ->update(['eta_at' => DB::raw('DATE_ADD(GREATEST(COALESCE(eta_at, NOW()), NOW()), INTERVAL 10 MINUTE)')]),
                'extend_prep' => DB::table('orders')->where('id', $id)->whereIn('status', ['confirmed', 'preparing'])
                    ->update(['prep_eta_at' => DB::raw('DATE_ADD(GREATEST(COALESCE(prep_eta_at, NOW()), NOW()), INTERVAL 10 MINUTE)')]),
                'pay_ok' => DB::table('orders')->where('id', $id)->where('payment_method', 'online')
                    ->update(['payment_status' => 'paid', 'paid_at' => DB::raw('NOW()')]),
                'pay_reject' => DB::table('orders')->where('id', $id)->where('payment_method', 'online')->where('payment_status', '!=', 'paid')
                    ->update(['payment_status' => 'rejected']),
                'dispatch' => DB::table('orders')->where('id', $id)->where('status', 'ready')->where('order_type', 'delivery')->update(['status' => 'out_for_delivery']),
                'pickup_ready' => DB::table('orders')->where('id', $id)->where('status', 'ready')->where('order_type', 'pickup')->update(['status' => 'pickup_ready']),
                'picked_up' => DB::table('orders')->where('id', $id)->where('status', 'pickup_ready')->update(['status' => 'picked_up']),
                'penalty_approve' => DB::table('orders')->where('id', $id)->where('penalty_status', 'pending')->update(['penalty_status' => 'approved']),
                'penalty_waive' => DB::table('orders')->where('id', $id)->where('penalty_status', 'pending')->update(['penalty_status' => 'waived']),
                'kpenalty_approve' => DB::table('orders')->where('id', $id)->where('kitchen_penalty_status', 'pending')->update(['kitchen_penalty_status' => 'approved']),
                'kpenalty_waive' => DB::table('orders')->where('id', $id)->where('kitchen_penalty_status', 'pending')->update(['kitchen_penalty_status' => 'waived']),
                'cancel' => DB::table('orders')->where('id', $id)->update(['status' => 'cancelled']),
                default => null,
            };
            if (in_array($a, ['penalty_approve', 'penalty_waive'], true)) {
                Ops::event($id, $a === 'penalty_approve' ? 'Late penalty approved' : 'Late penalty waived');
            }
            if (in_array($a, ['kpenalty_approve', 'kpenalty_waive'], true)) {
                Ops::event($id, $a === 'kpenalty_approve' ? 'Kitchen late penalty approved' : 'Kitchen late penalty waived');
            }
            if (in_array($a, ['extend_eta', 'extend_prep'], true)) {
                Ops::event($id, 'Admin extended the time by 10 minutes');
            }
        }
        if ($t === 'reservations' && ($request->has('st') || $request->has('resend'))) {
            $rid = (int) $request->input('id', $request->input('resend'));
            $res = Ops::row('SELECT * FROM reservations WHERE id=?', [$rid]);
            if ($res) {
                $st = $request->has('resend') ? $res['status'] : (in_array($request->input('st'), ['confirmed', 'cancelled'], true) ? $request->input('st') : 'pending');
                if (! $request->has('resend')) {
                    DB::table('reservations')->where('id', $rid)->update(['status' => $st]);
                    $res['status'] = $st;
                }
                if (in_array($st, ['confirmed', 'cancelled'], true)) {
                    $sent = Notify::reservation($res, $st);
                    $msg = 'Reservation #'.$rid.' '.$st.'. '.($sent ? implode(' · ', $sent) : 'No email on file – use the WhatsApp / SMS buttons to tell the customer.');

                    return redirect('/admin/inbox?t=reservations')->with('msg', $msg);
                }
            }
        }

        if ($request->input('back') === 'late-report') {
            $m = preg_match('/^\d{4}-\d{2}$/', (string) $request->input('month')) ? $request->input('month') : date('Y-m');

            return redirect('/admin/late-report?month='.$m);
        }

        return redirect("/admin/inbox?t=$t");
    }

    // ---------- late-delivery report ----------
    public function lateReport(Request $request)
    {
        $month = preg_match('/^\d{4}-\d{2}$/', (string) $request->query('month')) ? $request->query('month') : date('Y-m');
        $from = $month.'-01';
        $where = "o.status='delivered' AND o.promised_eta_at IS NOT NULL AND o.delivered_at>=? AND o.delivered_at<DATE_ADD(?,INTERVAL 1 MONTH)";
        $agg = "COUNT(*) deliveries,SUM(o.late_minutes>0) late_orders,
            ROUND(100*SUM(o.late_minutes=0)/COUNT(*)) ontime_pct,
            COALESCE(ROUND(AVG(NULLIF(o.late_minutes,0))),0) avg_late,
            SUM(o.penalty_status='approved') penalties,
            COALESCE(SUM(CASE WHEN o.penalty_status='approved' THEN o.penalty_amount ELSE 0 END),0) penalty_total,
            SUM(o.penalty_status='pending') pending";

        $kwhere = "o.ready_at>=? AND o.ready_at<DATE_ADD(?,INTERVAL 1 MONTH) AND o.promised_prep_eta_at IS NOT NULL";
        $kagg = "COUNT(*) orders_made,SUM(o.kitchen_late_minutes>0) late_orders,
            ROUND(100*SUM(o.kitchen_late_minutes=0)/COUNT(*)) ontime_pct,
            COALESCE(ROUND(AVG(NULLIF(o.kitchen_late_minutes,0))),0) avg_late,
            SUM(o.kitchen_penalty_status='approved') penalties,
            COALESCE(SUM(CASE WHEN o.kitchen_penalty_status='approved' THEN o.kitchen_penalty_amount ELSE 0 END),0) penalty_total,
            SUM(o.kitchen_penalty_status='pending') pending";

        $dt = Ops::row("SELECT COUNT(*) deliveries,COALESCE(SUM(o.late_minutes>0),0) late_orders,ROUND(100*SUM(o.late_minutes=0)/COUNT(*)) ontime_pct,
            COALESCE(SUM(o.penalty_status='pending'),0) pending,
            COALESCE(SUM(CASE WHEN o.penalty_status='pending' THEN o.penalty_amount ELSE 0 END),0) pending_rs,
            COALESCE(SUM(CASE WHEN o.penalty_status='approved' THEN o.penalty_amount ELSE 0 END),0) approved_rs
            FROM orders o WHERE $where", [$from, $from]);
        $kt = Ops::row("SELECT COUNT(*) orders_made,COALESCE(SUM(o.kitchen_late_minutes>0),0) late_orders,ROUND(100*SUM(o.kitchen_late_minutes=0)/COUNT(*)) ontime_pct,
            COALESCE(SUM(o.kitchen_penalty_status='pending'),0) pending,
            COALESCE(SUM(CASE WHEN o.kitchen_penalty_status='pending' THEN o.kitchen_penalty_amount ELSE 0 END),0) pending_rs,
            COALESCE(SUM(CASE WHEN o.kitchen_penalty_status='approved' THEN o.kitchen_penalty_amount ELSE 0 END),0) approved_rs
            FROM orders o WHERE $kwhere", [$from, $from]);

        return view('admin.late-report', [
            'month' => $month,
            'prev' => date('Y-m', strtotime($from.' -1 month')),
            'next' => date('Y-m', strtotime($from.' +1 month')),
            'dt' => $dt, 'kt' => $kt,
            'riders' => Ops::rows("SELECT s.name,$agg FROM orders o JOIN staff_members s ON s.id=o.delivery_staff_id WHERE $where GROUP BY s.id,s.name ORDER BY late_orders DESC", [$from, $from]),
            'sups' => Ops::rows("SELECT s.name,$agg FROM orders o JOIN staff_members s ON s.id=o.delivery_supervisor_id WHERE $where GROUP BY s.id,s.name ORDER BY late_orders DESC", [$from, $from]),
            'kchefs' => Ops::rows("SELECT s.name,$kagg FROM orders o JOIN staff_members s ON s.id=o.kitchen_staff_id WHERE $kwhere GROUP BY s.id,s.name ORDER BY late_orders DESC", [$from, $from]),
            'ksups' => Ops::rows("SELECT s.name,$kagg FROM orders o JOIN staff_members s ON s.id=o.kitchen_supervisor_id WHERE $kwhere GROUP BY s.id,s.name ORDER BY late_orders DESC", [$from, $from]),
            'klate' => Ops::rows("SELECT o.id,o.ready_at,o.promised_prep_eta_at,o.kitchen_late_minutes,o.kitchen_late_reason,o.kitchen_penalty_amount,o.kitchen_penalty_status,c.name chef,s.name supervisor FROM orders o LEFT JOIN staff_members c ON c.id=o.kitchen_staff_id LEFT JOIN staff_members s ON s.id=o.kitchen_supervisor_id WHERE $kwhere AND o.kitchen_late_minutes>0 ORDER BY o.ready_at DESC", [$from, $from]),
            'late' => Ops::rows("SELECT o.id,o.delivered_at,o.promised_eta_at,o.late_minutes,o.late_level,o.late_reason,o.penalty_amount,o.penalty_status,r.name rider,s.name supervisor FROM orders o LEFT JOIN staff_members r ON r.id=o.delivery_staff_id LEFT JOIN staff_members s ON s.id=o.delivery_supervisor_id WHERE $where AND o.late_minutes>0 ORDER BY o.delivered_at DESC", [$from, $from]),
        ]);
    }

    // ---------- staff ----------
    public function staff(Request $request)
    {
        $edit = $request->query('edit') ? Ops::row('SELECT * FROM staff_members WHERE id=?', [(int) $request->query('edit')]) : null;

        return view('admin.staff', ['edit' => $edit, 'rows' => Ops::rows('SELECT * FROM staff_members WHERE active=1 ORDER BY role,name')]);
    }

    public function staffPost(Request $request)
    {
        if ($request->has('delete')) {
            DB::table('staff_members')->where('id', (int) $request->input('delete'))->update(['active' => 0]);
        } else {
            $id = (int) $request->input('id', 0);
            $name = trim((string) $request->input('name', ''));
            $role = (string) $request->input('role', 'chef');
            $phone = trim((string) $request->input('phone', ''));
            $allowed = ['kitchen_supervisor', 'chef', 'kitchen_assistant', 'delivery_supervisor', 'rider', 'order_taker', 'order_taking_supervisor'];
            if ($name && in_array($role, $allowed, true)) {
                if ($id) {
                    DB::table('staff_members')->where('id', $id)->update(['name' => $name, 'role' => $role, 'phone' => $phone, 'active' => 1]);
                } else {
                    DB::table('staff_members')->insert(['name' => $name, 'role' => $role, 'phone' => $phone]);
                }
            }
        }

        return redirect('/admin/staff');
    }

    // ---------- site settings ----------
    public function settings()
    {
        return view('admin.settings', ['rows' => Ops::rows('SELECT * FROM settings')]);
    }

    public function settingsPost(Request $request)
    {
        foreach ((array) $request->input('s', []) as $k => $v) {
            DB::table('settings')->where('k', $k)->update(['v' => trim((string) $v)]);
        }

        return redirect('/admin/settings')->with('msg', 'Saved.');
    }

    // ---------- password + PINs ----------
    public function password()
    {
        return view('admin.password', ['m' => session('msg')]);
    }

    public function passwordPost(Request $request)
    {
        $m = '';
        if ($request->has('kpin') || $request->has('dpin')) {
            $kind = $request->has('kpin') ? 'kitchen' : 'delivery';
            $pin = (string) $request->input($kind[0].'pin');
            if (preg_match('/^\d{4,8}$/', $pin)) {
                DB::statement("REPLACE INTO {$kind}_pin VALUES(1,?)", [password_hash($pin, PASSWORD_DEFAULT)]);
                $m = ucfirst($kind).' PIN changed.';
            } else {
                $m = 'PIN must be 4 to 8 digits.';
            }
        } else {
            $a = DB::table('admins')->where('id', session('admin'))->first();
            $new = (string) $request->input('new');
            if ($a && password_verify((string) $request->input('old'), $a->password) && strlen($new) >= 6) {
                DB::table('admins')->where('id', $a->id)->update(['password' => password_hash($new, PASSWORD_DEFAULT)]);
                $m = 'Password changed.';
            } else {
                $m = 'Wrong current password or new password under 6 characters.';
            }
        }

        return redirect('/admin/password')->with('msg', $m);
    }

    // ---------- website content (page texts, logo, images) ----------
    public function content()
    {
        Cms::boot();

        return view('admin.content', ['fields' => Cms::fields()]);
    }

    public function contentPost(Request $request)
    {
        foreach (Cms::fields() as $k => [$label, $type]) {
            if ($type === 'file') {
                $f = $request->file('f_'.$k);
                if ($f && $f->isValid() && in_array(strtolower($f->getClientOriginalExtension()), ['jpg', 'jpeg', 'png', 'webp'], true)) {
                    $n = bin2hex(random_bytes(8)).'.'.strtolower($f->getClientOriginalExtension());
                    $f->move(public_path('uploads'), $n);
                    Cms::set($k, $n);
                } elseif ($request->has('clear_'.$k)) {
                    Cms::set($k, '');
                }
            } elseif ($type === 'check') {
                Cms::set($k, $request->has('s_'.$k) ? '1' : '0');
            } else {
                Cms::set($k, trim((string) $request->input('s_'.$k, '')));
            }
        }

        return redirect('/admin/content')->with('msg', 'Saved. The website is updated.');
    }
}
