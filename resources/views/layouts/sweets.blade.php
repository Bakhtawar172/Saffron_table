@php use App\Support\Site; @endphp
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Saffron Table – {{ $title ?? 'House of Sweets' }}</title>
@include('partials.head')
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet"><link rel="stylesheet" href="{{ asset('assets/sweets.css') }}"><link rel="stylesheet" href="{{ asset('assets/saffron-fx.css') }}"></head><body>
<header class="sh"><a class="sh-logo" href="{{ url('sweets') }}"><img src="{{ asset('assets/img/logo-sweets.png') }}" alt="Saffron Sweets"></a>
<nav id="snav"><a href="{{ url('sweets') }}#shop">OUR MENU</a><a href="{{ url('sweets') }}#shop">WHAT'S BAKING</a><a href="{{ url('contact') }}?type=custom">CUSTOM ORDERS</a><a href="{{ url('sweets') }}#story">EXPLORE RECIPES</a><a href="{{ url('locations') }}">FIND US</a></nav>
<div class="sh-r"><a class="sh-cart" href="{{ url('sweets/cart') }}" aria-label="Sweets cart"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 7h12l-1 13H7z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg><b id="scount">{{ $scount ?? 0 }}</b></a><a class="sh-cta" href="{{ url('sweets') }}#shop">SHOP NOW <svg viewBox="0 0 12 12" width="12" height="12" fill="none" stroke="#fff" stroke-width="1.3"><path d="M2 10L10 2M4 2h6v6"/></svg></a></div><button id="sbm" aria-label="Menu">☰</button></header>
@yield('content')
<footer class="sf"><div class="sf-grid"><div><img class="sf-logo" src="{{ asset('assets/img/logo-sweets.png') }}" alt="Saffron Table"></div>
<div class="sf-l"><a href="{{ url('sweets') }}#shop">What's Baking</a><a href="{{ url('sweets') }}#story">Meet The Bakers</a><a href="{{ url('contact') }}?type=custom">Custom Orders</a><a href="{{ url('sweets') }}#story">Explore Recipes</a><a href="{{ url('locations') }}">Find Us</a><a href="{{ session('uid') ? url('my-orders') : url('login') }}">Login/Signup</a><a href="{{ url('terms') }}">Terms &amp; Conditions</a><a href="{{ url('privacy') }}">Privacy Policy</a></div>
<div class="sf-l"><span>0300-0000000</span><span>hello@saffrontable.example</span><span>12 Saffron Lane, Demo District, Lahore, Pakistan</span><a href="{{ url('/') }}" class="sf-back">← Saffron Table Restaurant</a></div>
<div class="sf-l">@if(!in_array(Site::setting('facebook'), ['', '#']))<a href="{{ Site::setting('facebook') }}">Facebook</a>@endif @if(!in_array(Site::setting('instagram'), ['', '#']))<a href="{{ Site::setting('instagram') }}">Instagram</a>@endif</div></div>
<div class="sf-copy">© {{ date('Y') }} Saffron Sweets. Fictional demo shop. All rights reserved.</div></footer>
@verbatim<script>document.getElementById('sbm').onclick=function(){document.getElementById('snav').classList.toggle('open')};</script>@endverbatim
@stack('scripts')
<script src="{{ asset('assets/saffron-fx.js') }}" defer></script>
@include('partials.consent')
</body></html>
