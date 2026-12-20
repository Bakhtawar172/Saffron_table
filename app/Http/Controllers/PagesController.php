<?php

namespace App\Http\Controllers;

use App\Support\Cms;
use App\Support\Notify;
use App\Support\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PagesController extends Controller
{
    private function data(string $title, array $extra = []): array
    {
        return array_merge(['old' => 'http://localhost/saffron-table', 'title' => $title], $extra);
    }

    public function locations()
    {
        return view('locations', $this->data('Locations', ['locations' => DB::table('locations')->get()]));
    }

    public function reserve()
    {
        Cms::boot();

        return view('reserve', $this->data('Reserve a Table', [
            'userEmail' => session('uid') ? (string) DB::table('users')->where('id', session('uid'))->value('email') : '',
            'branches' => DB::table('locations')->pluck('name'),
            'today' => now('Asia/Karachi')->format('Y-m-d'),
        ]));
    }

    public function reserveStore(Request $request)
    {
        Cms::boot();
        $d = $request->validate([
            'name' => 'required|max:100',
            'phone' => ['required', 'regex:/^[0-9+\- ]{7,20}$/'],
            'email' => 'nullable|email|max:120',
            'branch' => 'required|max:100',
            'date' => 'required|date|after_or_equal:'.now('Asia/Karachi')->toDateString(),
            'time' => 'required|max:20',
            'guests' => 'required|integer|min:1|max:200',
            'note' => 'nullable|max:1000',
        ]);

        $row = [
            'name' => trim($d['name']),
            'phone' => trim($d['phone']),
            'email' => trim($d['email'] ?? ''),
            'branch' => $d['branch'],
            'res_date' => $d['date'],
            'res_time' => $d['time'],
            'guests' => $d['guests'],
            'note' => trim($d['note'] ?? ''),
        ];
        $id = DB::table('reservations')->insertGetId($row);

        // "We received your request" email to the customer + alert email to the restaurant
        Notify::reservation($row + ['id' => $id], 'received', true);

        return redirect('/reserve')->with('ok', true)->with('ok_email', $row['email'] !== '');
    }

    public function contact(Request $request)
    {
        $email = Site::setting('email');
        if (! $email || stripos($email, 'example.com') !== false) {
            $email = 'hello@saffrontable.example';
        }
        $phone = Site::setting('phone');
        if (! $phone || preg_match('/0000000/', $phone)) {
            $phone = '+92 300 0000000';
        }
        $address = Site::setting('address') ?: '12 Saffron Lane, Demo District, Lahore';

        return view('contact', $this->data('Contact', [
            'rows' => [['mail', 'EMAIL', $email], ['phone', 'PHONE', $phone], ['pin', 'ADDRESS', $address]],
            'prefill' => $request->query('type') === 'catering' ? 'Catering enquiry: ' : '',
        ]));
    }

    public function contactStore(Request $request)
    {
        $d = $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|max:120',
            'phone' => 'nullable|max:40',
            'message' => 'required|max:5000',
        ]);

        $msg = trim($d['message']);
        if (trim($d['phone'] ?? '') !== '') {
            $msg = 'Phone: '.trim($d['phone'])."\n\n".$msg;
        }
        DB::table('messages')->insert(['name' => trim($d['name']), 'email' => trim($d['email']), 'message' => $msg]);

        return redirect('/contact')->with('ok', true);
    }

    public function terms()
    {
        return view('terms', $this->data('Terms & Conditions'));
    }
}
