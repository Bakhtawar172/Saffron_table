@php use App\Support\Site; use Illuminate\Support\Facades\DB; @endphp
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>{{ $title ?? 'Home' }} | {{ Site::setting('site_name') }}</title>
@include('partials.head')
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"><link rel="stylesheet" href="{{ asset('assets/style.css') }}"><link rel="stylesheet" href="{{ asset('assets/saffron.css') }}"><link rel="stylesheet" href="{{ asset('assets/cms.css') }}"><link rel="stylesheet" href="{{ asset('assets/saffron-fx.css') }}"></head><body class="site">
@php use App\Support\Cms; Cms::boot(); $cmsPage = request()->path() === '/' ? 'home' : request()->path(); @endphp
@if(Cms::t('announce_on') === '1' && Cms::t('announce_text') !== '')<div class="cms-announce">@if(Cms::t('announce_link') !== '')<a href="{{ Cms::link(Cms::t('announce_link')) }}">{{ Cms::t('announce_text') }}</a>@else{{ Cms::t('announce_text') }}@endif</div>@endif
<header class="top"><a class="logo" href="{{ url('/') }}"><img class="brand-img" src="{{ Cms::logo() }}" alt="{{ Site::setting('site_name') ?: 'SAFFRON TABLE' }}" width="284" height="60">
</a>
<nav id="nav"><a href="{{ url('menu') }}">MENU</a><a href="{{ url('locations') }}">LOCATIONS</a><a href="{{ url('reserve') }}">RESERVATIONS</a><a href="{{ url('contact') }}">CONTACT</a></nav>
<div class="rt">@if(session('uid'))<a class="al" href="{{ url('my-orders') }}">MY ORDERS</a> <a class="al" href="{{ url('logout') }}">LOGOUT</a>@else<a class="al" href="{{ url('login') }}">LOGIN</a>@endif <a class="cartl" href="{{ url('cart') }}" aria-label="Cart"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 7h12l-1 13H7z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg><b>{{ array_sum(session('cart', [])) }}</b></a><a class="pill cta" href="{{ url('reserve') }}">RESERVE A TABLE <svg viewBox="0 0 12 12" width="12" height="12" fill="none" stroke="#fff" stroke-width="1.3"><path d="M2 10L10 2M4 2h6v6"/></svg></a></div><button id="bm" aria-label="Menu">☰</button></header>

@if($cmsPage !== 'home')@include('partials.blocks', ['page' => $cmsPage, 'pos' => 'top'])@endif
@yield('content')
@if($cmsPage !== 'home')@include('partials.blocks', ['page' => $cmsPage, 'pos' => 'bottom'])@endif
<footer class="foot"><div class="fgrid">
<div><a class="logo" href="{{ url('/') }}"><img class="brand-img" src="{{ Cms::logo() }}" alt="{{ Site::setting('site_name') ?: 'SAFFRON TABLE' }}" width="284" height="60">
</a></div>
<div class="fl"><a href="{{ url('/') }}">HOME</a><a href="{{ url('menu') }}">MENU</a><a href="{{ url('locations') }}">LOCATIONS</a><a href="{{ url('reserve') }}">RESERVE A TABLE</a><a href="{{ url('contact') }}">CONTACT</a><a href="{{ url('/') }}#insights">BLOG</a><a href="{{ url('terms') }}">TERMS &amp; CONDITIONS</a><a href="{{ url('privacy') }}">PRIVACY POLICY</a></div>
<div class="fl">@foreach(DB::table('categories')->orderBy('sort')->get() as $c)<a href="{{ url('menu') }}?c={{ $c->id }}">{{ strtoupper($c->name) }}</a>@endforeach </div>
<div><b class="fol">Follow</b><div class="soc">@if(!in_array(Site::setting('instagram'), ['', '#'])) <a href="{{ Site::setting('instagram') }}" aria-label="Instagram"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="#fff" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="#fff"/></svg></a> @endif @if(!in_array(Site::setting('facebook'), ['', '#'])) <a href="{{ Site::setting('facebook') }}" aria-label="Facebook"><svg viewBox="0 0 24 24" width="20" height="20" fill="#fff"><path d="M14 8V6.5c0-.7.2-1.1 1.2-1.1H17V2.2C16.6 2.1 15.6 2 14.5 2 12 2 10.3 3.5 10.3 6.2V8H7.5v3.5h2.8V22H14V11.5h2.7L17.2 8z"/></svg></a> @endif</div></div>
</div>@if(Cms::t('footer_text') !== '')<div class="cms-foot">{!! nl2br(Cms::md(Cms::t('footer_text'))) !!}</div>@endif</footer>
<div class="demo-credit">Saffron Table is a fictional demo restaurant. Portfolio project by bakht_webdev.</div>
<script>document.getElementById('bm').onclick=function(){document.getElementById('nav').classList.toggle('open')}</script><script src="{{ asset('assets/saffron-fx.js') }}" defer></script>@include('partials.consent')
</body></html>
