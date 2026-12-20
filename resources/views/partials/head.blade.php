@php
  $p = request()->path();
  $descriptions = [
    '/' => 'Saffron Table is a multi-cuisine family restaurant in Lahore. Order online, reserve a table and find our branches.',
    'menu' => 'Browse the Saffron Table menu of Pakistani, Chinese and Continental dishes and order online in Lahore.',
    'locations' => 'Find Saffron Table restaurant branches in Lahore with addresses and directions.',
    'reserve' => 'Reserve a table online at your nearest Saffron Table branch in Lahore.',
    'contact' => 'Contact Saffron Table for questions, feedback, catering and custom orders.',
    'sweets' => 'Saffron Sweets: mithai, cakes, breads and nimko from Lahore.',
    'terms' => 'Terms and conditions for ordering and reservations at Saffron Table.',
    'privacy' => 'How Saffron Table collects, uses and protects your personal information.',
  ];
  $desc = request()->is('item/*') && !empty($it->description) ? \Illuminate\Support\Str::limit($it->description, 155) : ($descriptions[$p] ?? $descriptions['/']);
  $private = request()->is('login', 'register', 'cart', 'sweets/cart', 'my-orders', 'pay/*');
@endphp
<meta name="description" content="{{ $desc }}">
@if($private)<meta name="robots" content="noindex">@endif
<link rel="canonical" href="{{ url()->current() }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Saffron Table">
<meta property="og:title" content="{{ $title ?? 'Saffron Table Restaurant' }}">
<meta property="og:description" content="{{ $desc }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ asset('assets/img/social-preview.jpg') }}">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="{{ asset('favicon.ico') }}">
<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
<style>:focus-visible{outline:2px solid #d8a24a;outline-offset:2px}img,video{max-width:100%}
@media(max-width:600px){.ct{display:block;overflow-x:auto}.row{grid-template-columns:1fr}}</style>
