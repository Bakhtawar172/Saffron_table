<?php

namespace App\Http\Controllers;

use App\Support\Cms;
use App\Support\Site;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        Cms::boot();
        // Pages not converted yet still open on the old site
        $old = 'http://localhost/saffron-table';

        $story = trim(Site::setting('story'));
        if (substr_count($story, "\n\n") < 2) {
            $story = "Welcome to Saffron Table, where every plate starts with a pinch of saffron and a lot of care. We opened our doors with one simple idea: honest ingredients, slow cooking and a table big enough for the whole family.\n\nToday our demo dining rooms in Lahore serve a menu that moves between rich Pakistani classics, bold Chinese favourites and relaxed Continental plates, all cooked fresh to order by our kitchen team.\n\nOrder online for delivery or pickup, reserve a table in seconds, and follow your order live from the kitchen to your door. **Saffron Table is a demo project** built to showcase a complete restaurant ordering platform.";
        }

        return view('home', [
            'old' => $old,
            'story' => $story,
            'name' => Site::setting('site_name') ?: 'SAFFRON TABLE',
            'heroTitle' => Site::setting('hero_title') ?: 'WORLD-CLASS CUISINES',
            'trending' => DB::table('items')->where('trending', 1)->where('active', 1)->limit(4)->get(),
            'locations' => DB::table('locations')->limit(3)->get(),
            'insights' => [['insight1','A Family Restaurant Built Around Saffron','locations'],['insight2','Weekend Hi-Tea: A Generous Spread of Small Plates','reserve'],['insight3','Breakfast Buffet: Fresh, Generous and Multi-Cuisine','reserve'],['insight4','Inside Our Kitchen: How We Cook to Order','menu']],
        ]);
    }
}
