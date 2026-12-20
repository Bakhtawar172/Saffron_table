<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Website content helpers: slideshow, text blocks, FAQ, banners and editable page texts.
 * Tables are created automatically the first time the site / admin is opened.
 */
class Cms
{
    private const FLAG = 'framework/cms_schema_v1';

    /** Editable page texts shown on admin > Website Content. key => [label, type, default, group] */
    public static function fields(): array
    {
        return [
            'announce_on'   => ['Show announcement bar', 'check', '', 'Announcement bar (top of every page)'],
            'announce_text' => ['Announcement text', 'text', '', 'Announcement bar (top of every page)'],
            'announce_link' => ['Announcement link (optional, e.g. /menu)', 'text', '', 'Announcement bar (top of every page)'],

            'site_name' => ['Website name', 'text', 'SAFFRON TABLE', 'Branding'],
            'site_logo' => ['Logo image', 'file', '', 'Branding'],

            'hero_title' => ['Main heading', 'text', 'WORLD-CLASS CUISINES', 'Home page'],
            'story'      => ['Main story text (blank line = new paragraph, **bold** = bold)', 'area', '', 'Home page'],
            'hero_image' => ['Story image', 'file', '', 'Home page'],
            'hero_btn1'  => ['First button label', 'text', 'ORDER NOW', 'Home page'],
            'hero_btn2'  => ['Second button label', 'text', 'EXPLORE MENU', 'Home page'],
            'trending_title'  => ['Trending section heading', 'text', "WHAT'S TRENDING", 'Home page'],
            'full_menu_btn'   => ['Full menu button label', 'text', 'FULL MENU', 'Home page'],
            'locations_title' => ['Locations section heading', 'text', 'SHOP COLLECTION LOCATIONS', 'Home page'],
            'all_locations_btn' => ['All locations button label', 'text', 'VIEW ALL LOCATIONS', 'Home page'],
            'more_title'  => ['"More from" heading (blank = MORE FROM + site name)', 'text', '', 'Home page'],
            'app_title'   => ['App section heading (blank = site name + APP)', 'text', '', 'Home page'],
            'app_text'    => ['App section text', 'area', "Meet the Saffron Table app concept: your personal gateway to a menu of Pakistani, Chinese and Continental dishes cooked fresh to order.\nWith the app you can: Explore the full menu with ease Customise and place your order in seconds Track your delivery in real time Unlock app-only offers", 'Home page'],
            'faq_label' => ['FAQ small label', 'text', 'FAQ', 'Home page'],
            'faq_title' => ['FAQ heading', 'text', 'Frequently Asked Questions', 'Home page'],
            'faq_sub'   => ['FAQ sub heading', 'text', 'Before you pick your table, here’s what to know.', 'Home page'],

            'reserve_title' => ['Reservation page heading', 'text', 'RESERVE A TABLE', 'Reservations'],
            'reserve_intro' => ['Reservation page intro text (optional)', 'area', '', 'Reservations'],
            'reserve_thanks' => ['Message shown after booking', 'text', 'Thank you! We received your request and will confirm shortly.', 'Reservations'],
            'reservation_admin_email' => ['Email that gets a copy of every new booking (blank = contact email)', 'text', '', 'Reservations'],
            'reservation_extra' => ['Extra line added to every confirmation message (e.g. "Please arrive 10 minutes early")', 'area', '', 'Reservations'],

            'phone'     => ['Phone', 'text', '', 'Contact & social'],
            'email'     => ['Email', 'text', '', 'Contact & social'],
            'address'   => ['Address', 'text', '', 'Contact & social'],
            'instagram' => ['Instagram link', 'text', '', 'Contact & social'],
            'facebook'  => ['Facebook link', 'text', '', 'Contact & social'],

            'footer_text' => ['Extra footer text (optional, **bold** works)', 'area', '', 'Footer'],
        ];
    }

    // ---------- schema ----------
    public static function boot(): void
    {
        static $done = false;
        if ($done) {
            return;
        }
        $done = true;
        $flag = storage_path(self::FLAG);
        @mkdir(dirname($flag), 0775, true);
        if (is_file($flag)) {
            return;
        }
        try {
            DB::statement('CREATE TABLE IF NOT EXISTS slides(id INT AUTO_INCREMENT PRIMARY KEY,image VARCHAR(255) NULL,title VARCHAR(200) NULL,subtitle VARCHAR(300) NULL,button_text VARCHAR(80) NULL,button_url VARCHAR(255) NULL,sort INT NOT NULL DEFAULT 0,active TINYINT NOT NULL DEFAULT 1)');
            DB::statement('CREATE TABLE IF NOT EXISTS blocks(id INT AUTO_INCREMENT PRIMARY KEY,title VARCHAR(200) NULL,body MEDIUMTEXT NULL,page VARCHAR(30) NOT NULL DEFAULT \'home\',position VARCHAR(30) NOT NULL DEFAULT \'after_story\',align VARCHAR(10) NOT NULL DEFAULT \'left\',style VARCHAR(10) NOT NULL DEFAULT \'plain\',sort INT NOT NULL DEFAULT 0,active TINYINT NOT NULL DEFAULT 1)');
            DB::statement('CREATE TABLE IF NOT EXISTS faqs(id INT AUTO_INCREMENT PRIMARY KEY,question VARCHAR(300) NOT NULL,answer MEDIUMTEXT NULL,sort INT NOT NULL DEFAULT 0,active TINYINT NOT NULL DEFAULT 1)');
            DB::statement('CREATE TABLE IF NOT EXISTS banners(id INT AUTO_INCREMENT PRIMARY KEY,title VARCHAR(200) NULL,button_text VARCHAR(80) NULL,link VARCHAR(255) NULL,image VARCHAR(255) NULL,sort INT NOT NULL DEFAULT 0,active TINYINT NOT NULL DEFAULT 1)');

            if (Schema::hasTable('reservations')) {
                foreach (['email' => 'VARCHAR(120) NULL', 'notified_at' => 'DATETIME NULL', 'notify_log' => 'VARCHAR(255) NULL'] as $c => $def) {
                    if (! Schema::hasColumn('reservations', $c)) {
                        DB::statement("ALTER TABLE reservations ADD COLUMN $c $def");
                    }
                }
                if (! Schema::hasColumn('reservations', 'status')) {
                    DB::statement("ALTER TABLE reservations ADD COLUMN status VARCHAR(20) NOT NULL DEFAULT 'pending'");
                }
            }

            if (DB::table('slides')->count() === 0) {
                DB::table('slides')->insert([
                    ['image' => 'assets/img/slide-1.jpg', 'title' => 'WORLD-CLASS CUISINES', 'subtitle' => 'Pakistani · Chinese · Continental', 'button_text' => 'ORDER NOW', 'button_url' => 'menu', 'sort' => 1, 'active' => 1],
                    ['image' => 'assets/img/slide-2.jpg', 'title' => 'AUTHENTIC DESI FLAVOUR', 'subtitle' => 'Cooked fresh to order by our kitchen team', 'button_text' => 'EXPLORE MENU', 'button_url' => 'menu', 'sort' => 2, 'active' => 1],
                    ['image' => 'assets/img/slide-3.jpg', 'title' => 'BOOK YOUR TABLE', 'subtitle' => 'Family dining at three demo branches in Lahore', 'button_text' => 'RESERVE NOW', 'button_url' => 'reserve', 'sort' => 3, 'active' => 1],
                ]);
            }
            if (DB::table('banners')->count() === 0) {
                DB::table('banners')->insert([
                    ['title' => 'Saffron Sweets', 'button_text' => 'EXPLORE SWEET SHOP', 'link' => 'sweets', 'image' => 'assets/img/banner-sweets.jpg', 'sort' => 1, 'active' => 1],
                    ['title' => 'Saffron Table – Catering', 'button_text' => 'TAP FOR QUERIES', 'link' => 'contact?type=catering', 'image' => 'assets/img/banner-catering.jpg', 'sort' => 2, 'active' => 1],
                ]);
            }
            if (DB::table('faqs')->count() === 0) {
                $f = [
                    ['What kind of food does Saffron Table serve?', 'We are a <strong>multi-cuisine family restaurant</strong> serving Pakistani, Chinese and Continental food, cooked fresh to order. Browse the full <a href="/menu">menu</a>.'],
                    ['Where are the Saffron Table branches?', 'This demo site has three sample branches in Lahore. See the <a href="/locations">locations</a> page for addresses and directions.'],
                    ['Does Saffron Table take reservations?', 'Yes. You can reserve a table online at any time from the <a href="/reserve">reservations</a> page.'],
                    ['Can I order Saffron Table food online?', 'Yes. Order from the <a href="/menu">online menu</a> for delivery or pickup.'],
                    ['Does Saffron Table offer catering?', 'Yes. Send your event query through the <a href="/contact?type=catering">contact</a> page and the team will get back to you.'],
                    ['Is this a real restaurant?', 'No. Saffron Table is a fictional demo restaurant created to showcase a full restaurant ordering platform.'],
                ];
                foreach ($f as $i => $q) {
                    DB::table('faqs')->insert(['question' => $q[0], 'answer' => $q[1], 'sort' => $i + 1, 'active' => 1]);
                }
            }
            @file_put_contents($flag, date('c'));
        } catch (\Throwable $e) {
            report($e); // never take the public site down because of the CMS
        }
    }

    // ---------- text ----------
    public static function t(string $key): string
    {
        $v = trim(Site::setting($key));
        if ($v !== '') {
            return $v;
        }

        return (string) (self::fields()[$key][2] ?? '');
    }

    public static function set(string $key, string $value): void
    {
        $q = DB::table('settings')->where('k', $key);
        if ($q->exists()) {
            $q->update(['v' => $value]);
        } else {
            DB::table('settings')->insert(['k' => $key, 'v' => $value]);
        }
    }

    /** Safe mini-markup for plain text fields: **bold**, *italic*, line breaks. */
    public static function md(string $text): string
    {
        $h = e($text);
        $h = preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $h);
        $h = preg_replace('/(?<!\*)\*(?!\*)(.+?)(?<!\*)\*(?!\*)/s', '<em>$1</em>', $h);

        return $h;
    }

    /** Image path helper: uploaded file name, assets/... path or full URL. */
    public static function img(?string $v): string
    {
        $v = (string) $v;
        if ($v === '') {
            return '';
        }
        if (preg_match('#^https?://#i', $v)) {
            return $v;
        }
        if (str_starts_with($v, 'assets/')) {
            return asset($v);
        }

        return asset('uploads/'.$v);
    }

    public static function link(?string $l): string
    {
        $l = trim((string) $l);
        if ($l === '' || $l === '#') {
            return '#';
        }
        if (preg_match('#^(https?:|mailto:|tel:)#i', $l)) {
            return $l;
        }

        return url(ltrim($l, '/'));
    }

    public static function logo(): string
    {
        $l = trim(Site::setting('site_logo'));

        return $l !== '' && is_file(public_path('uploads/'.$l)) ? asset('uploads/'.$l) : asset('assets/img/logo-saffron.png');
    }

    // ---------- data ----------
    public static function slides(): array
    {
        self::boot();
        try {
            return DB::table('slides')->where('active', 1)->orderBy('sort')->orderBy('id')->get()->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function blocks(string $page, string $pos): array
    {
        self::boot();
        try {
            return DB::table('blocks')->where('active', 1)->where('page', $page)->where('position', $pos)->orderBy('sort')->orderBy('id')->get()->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function faqs(): array
    {
        self::boot();
        try {
            return DB::table('faqs')->where('active', 1)->orderBy('sort')->orderBy('id')->get()->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function banners(): array
    {
        self::boot();
        try {
            return DB::table('banners')->where('active', 1)->orderBy('sort')->orderBy('id')->get()->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    /** Turn root-relative links (/menu) into links that also work in a sub-folder install. */
    public static function fixLinks(string $html): string
    {
        $base = rtrim(url('/'), '/');

        return preg_replace('/href="\/(?!\/)/', 'href="'.$base.'/', $html);
    }

    // ---------- html sanitiser for the visual editor ----------
    public static function clean(string $html): string
    {
        $html = trim($html);
        if ($html === '') {
            return '';
        }
        $allowed = ['p', 'br', 'b', 'strong', 'i', 'em', 'u', 's', 'h2', 'h3', 'h4', 'ul', 'ol', 'li', 'a', 'span', 'div', 'blockquote', 'hr', 'img', 'font'];
        $attrs = ['href', 'target', 'rel', 'src', 'alt', 'style', 'color', 'size'];

        $dom = new \DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8"?><div id="cms-root">'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        $root = $dom->getElementById('cms-root');
        if (! $root) {
            return e(strip_tags($html));
        }

        $walk = function (\DOMNode $node) use (&$walk, $allowed, $attrs) {
            foreach (iterator_to_array($node->childNodes) as $c) {
                if ($c instanceof \DOMElement) {
                    $tag = strtolower($c->tagName);
                    if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'textarea', 'select', 'link', 'meta', 'svg', 'math'], true)) {
                        $node->removeChild($c);
                        continue;
                    }
                    $walk($c);
                    if (! in_array($tag, $allowed, true)) {
                        while ($c->firstChild) {
                            $node->insertBefore($c->firstChild, $c);
                        }
                        $node->removeChild($c);
                        continue;
                    }
                    foreach (iterator_to_array($c->attributes) as $a) {
                        $n = strtolower($a->name);
                        $v = trim($a->value);
                        if (! in_array($n, $attrs, true)) {
                            $c->removeAttribute($a->name);
                        } elseif (in_array($n, ['href', 'src'], true) && ! preg_match('#^(https?://|mailto:|tel:|/|\#)#i', $v)) {
                            $c->removeAttribute($a->name);
                        } elseif ($n === 'src' && preg_match('#^(javascript|data):#i', $v)) {
                            $c->removeAttribute($a->name);
                        } elseif ($n === 'style') {
                            $keep = [];
                            foreach (explode(';', $v) as $decl) {
                                if (preg_match('/^\s*(color|background-color|font-size|font-weight|font-style|text-decoration|text-align)\s*:\s*([#\w\s,.%()-]+)\s*$/i', $decl, $m) && ! preg_match('/url|expression|javascript/i', $m[2])) {
                                    $keep[] = strtolower($m[1]).':'.trim($m[2]);
                                }
                            }
                            $keep ? $c->setAttribute('style', implode(';', $keep)) : $c->removeAttribute('style');
                        }
                    }
                    if ($tag === 'a' && $c->getAttribute('target') === '_blank') {
                        $c->setAttribute('rel', 'noopener');
                    }
                }
            }
        };
        $walk($root);

        $out = '';
        foreach ($root->childNodes as $c) {
            $out .= $dom->saveHTML($c);
        }

        return trim($out);
    }
}
