<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class SitemapController extends Controller
{
    public function sitemap()
    {
        $urls = array_map('url', ['/', 'menu', 'locations', 'reserve', 'contact', 'sweets', 'terms', 'privacy']);
        foreach (DB::table('items')->where('active', 1)->pluck('id') as $id) {
            $urls[] = url('item/'.$id);
        }
        $xml = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ($urls as $u) {
            $xml .= '<url><loc>'.e($u).'</loc></url>';
        }

        return response($xml.'</urlset>')->header('Content-Type', 'application/xml');
    }

    public function robots()
    {
        $lines = ['User-agent: *'];
        foreach (['admin', 'kitchen', 'delivery', 'order-taken', 'cart', 'my-orders', 'pay', 'sweets/cart'] as $p) {
            $lines[] = 'Disallow: /'.$p;
        }
        $lines[] = 'Sitemap: '.url('sitemap.xml');

        return response(implode("\n", $lines))->header('Content-Type', 'text/plain');
    }
}
