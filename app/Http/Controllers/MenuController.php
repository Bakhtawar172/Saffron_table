<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $category = (int) $request->query('c', 0);
        $search = trim((string) $request->query('q', ''));
        $cats = DB::table('categories')->orderBy('sort')->orderBy('id')->get();

        $query = DB::table('items')->where('active', 1);
        if ($category) {
            $query->where('category_id', $category);
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")->orWhere('description', 'like', "%$search%");
            });
        }

        return view('menu', [
            'old' => 'http://localhost/saffron-table',
            'title' => 'Our Menu',
            'category' => $category,
            'search' => $search,
            'cats' => $cats,
            'currentName' => $cats->firstWhere('id', $category)->name ?? 'All dishes',
            'items' => $query->orderByDesc('trending')->orderByDesc('id')->get(),
            'ratings' => DB::table('reviews')
                ->selectRaw('item_id, AVG(rating) avg_rating, COUNT(*) review_count')
                ->groupBy('item_id')->get()->keyBy('item_id'),
        ]);
    }
}
