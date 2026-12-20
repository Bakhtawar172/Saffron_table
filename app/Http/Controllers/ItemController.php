<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ItemController extends Controller
{
    public function show(int $id)
    {
        $item = DB::table('items')->where('id', $id)->where('active', 1)->first();
        abort_unless($item, 404, 'Dish not found');

        $uid = session('uid');
        $user = $uid ? DB::table('users')->where('id', $uid)->first() : null;

        // Only customers with a delivered/collected order containing this dish may review
        $can = false;
        if ($user) {
            $can = DB::table('orders')
                ->where('user_id', $uid)
                ->whereIn('status', ['delivered', 'picked_up'])
                ->whereRaw('FIND_IN_SET(?, item_ids)', [$id])
                ->exists();
        } else {
            session()->put('next', '/item/'.$id); // come back here after login
        }

        $reviews = DB::table('reviews as r')
            ->leftJoin('users as u', 'u.id', '=', 'r.user_id')
            ->where('r.item_id', $id)
            ->orderByDesc('r.id')
            ->select('r.*', 'u.name')
            ->get();

        return view('item', [
            'old' => 'http://localhost/saffron-table',
            'title' => $item->name,
            'it' => $item,
            'user' => $user,
            'can' => $can,
            'reviews' => $reviews,
            'avg' => $reviews->count() ? $reviews->avg('rating') : 0,
        ]);
    }

    public function review(Request $request, int $id)
    {
        $uid = session('uid');
        abort_unless($uid, 403);

        $allowed = DB::table('orders')
            ->where('user_id', $uid)
            ->whereIn('status', ['delivered', 'picked_up'])
            ->whereRaw('FIND_IN_SET(?, item_ids)', [$id])
            ->exists();
        abort_unless($allowed, 403);

        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|max:2000',
        ]);

        DB::statement(
            'INSERT INTO reviews(user_id,item_id,rating,comment) VALUES(?,?,?,?)
             ON DUPLICATE KEY UPDATE rating=VALUES(rating),comment=VALUES(comment),created=NOW()',
            [$uid, $id, $data['rating'], trim($data['comment'])]
        );

        return redirect('/item/'.$id)->with('msg', 'Thank you for your review!');
    }
}
