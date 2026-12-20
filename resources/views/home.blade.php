@extends('layouts.app')
@php use App\Support\Site; use App\Support\Cms; @endphp
@php $arrow = '<svg viewBox="0 0 12 12" width="12" height="12" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M2 10L10 2M4 2h6v6"/></svg>'; @endphp
@php $arr2 = '<svg viewBox="0 0 16 16" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 8h12M9 3l5 5-5 5"/></svg>'; @endphp
@section('content')
@include('partials.slider')
@include('partials.blocks', ['page' => 'home', 'pos' => 'top'])
<section class="hm-wrap hm-story"><div class="hm-img">{!! Site::pic(Site::setting('hero_image'), '', 'Saffron Table signature food platter') !!}</div>
<div><h1>{{ $heroTitle }}</h1>@foreach(preg_split('/\n\s*\n/', $story) as $p)<p>{!! Cms::md($p) !!}</p>@endforeach<div class="hm-btns"><a class="hm-pill" href="{{ url('menu') }}">{{ Cms::t('hero_btn1') }} {!! $arrow !!}</a><a class="hm-pill" href="{{ url('menu') }}">{{ Cms::t('hero_btn2') }} {!! $arrow !!}</a></div></div></section>
@include('partials.blocks', ['page' => 'home', 'pos' => 'after_story'])

<section class="hm-trend"><div class="hm-wrap"><h2 class="hm-h2">{{ Cms::t('trending_title') }}</h2>
<div class="hm-grid4">@foreach($trending as $i)<a class="hm-dish" href="{{ url('item/'.$i->id) }}"><div class="sq">{!! Site::pic($i->image, '', $i->name) !!}</div><h3>{{ $i->name }}</h3></a>@endforeach </div>
<p class="hm-c" style="margin:50px 0 0"><a class="hm-pill" href="{{ url('menu') }}">{{ Cms::t('full_menu_btn') }} {!! $arr2 !!}</a></p></div></section>
@include('partials.blocks', ['page' => 'home', 'pos' => 'after_trending'])

<section class="hm-light hm-loc"><div class="hm-wrap"><h2 class="hm-h2">{{ Cms::t('locations_title') }}</h2>
<div class="hm-grid3">@foreach($locations as $l)@php $map = $l->map_url ?: 'https://www.google.com/maps/search/?api=1&query='.urlencode('Saffron Table '.$l->name.' '.$l->address); @endphp<div><div class="hm-ph">{!! Site::pic($l->image, '', $l->name) !!}</div><h3>{{ $l->name }}</h3><p>{{ $l->address }}</p><a class="hm-pill dk wide" href="{{ $map }}" target="_blank" rel="noopener">GET DIRECTIONS {!! $arrow !!}</a></div>@endforeach </div>
<p class="hm-c" style="margin:46px 0 0"><a class="hm-pill dk" href="{{ url('locations') }}">{{ Cms::t('all_locations_btn') }} {!! $arr2 !!}</a></p></div></section>
@include('partials.blocks', ['page' => 'home', 'pos' => 'after_locations'])

<section class="hm-more"><div class="hm-wrap"><h2 class="hm-h2">{{ Cms::t('more_title') ?: 'MORE FROM '.strtoupper($name) }}</h2></div><hr class="hm-rule">
<div class="hm-wrap hm-banners" style="padding-top:0">
@foreach(Cms::banners() as $bn)<a class="hm-banner" href="{{ Cms::link($bn->link) }}">@if($bn->image)<img src="{{ Cms::img($bn->image) }}" alt="{{ $bn->title }}" loading="lazy">@endif<div class="hm-bt"><h3>{{ $bn->title }}</h3>@if($bn->button_text)<span>{{ $bn->button_text }} {!! $arr2 !!}</span>@endif</div></a>@endforeach</div></section>

<section class="hm-light hm-ins" id="insights"><div class="hm-wrap"><h2 class="hm-h2">FRESH INSIGHTS</h2></div><div style="border-top:1px solid #e7dfd9"><div class="hm-wrap hm-grid4i">@foreach($insights as $x)<div><div class="sq">@if(is_file(public_path('assets/img/'.$x[0].'.mp4')))<video src="{{ asset('assets') }}/img/{{ $x[0] }}.mp4" poster="{{ asset('assets') }}/img/{{ $x[0] }}.jpg" autoplay muted loop playsinline preload="metadata" disablepictureinpicture aria-label="{{ $x[1] }}"></video>@else <img src="{{ asset('assets') }}/img/{{ $x[0] }}.jpg" alt="{{ $x[1] }}" loading="lazy">@endif</div><h3>{{ $x[1] }}</h3><a class="hm-pill dk wide" href="{{ url($x[2]) }}">LEARN MORE {!! $arrow !!}</a></div>@endforeach </div></div></section>

<section class="hm-app"><div class="hm-wrap hm-appgrid"><div><h2>{{ Cms::t('app_title') ?: strtoupper($name).' APP' }}</h2><p>{!! nl2br(Cms::md(Cms::t('app_text'))) !!}</p>
<span class="hm-store" title="Coming soon"><svg viewBox="0 0 24 24" width="30" height="30"><path d="M3.6 2.2l10.2 9.8-10.2 9.8c-.4-.3-.6-.8-.6-1.4V3.6c0-.6.2-1.1.6-1.4z" fill="#00c3ff"/><path d="M17.2 8.7l-3.4 3.3L3.6 2.2c.4-.3 1-.4 1.600-.1z" fill="#00e676"/><path d="M17.2 15.300l-3.400-3.300 3.400-3.300 3.500 2c1 .6 1 1.900 0 2.500z" fill="#ffc400"/><path d="M13.800 12l3.400 3.300-12 6.600c-.6.300-1.200.2-1.600-.1z" fill="#ff3d57"/></svg><span><small>Get it on</small><b>Google Play</b></span></span>
<span class="hm-store" title="Coming soon"><svg viewBox="0 0 24 24" width="28" height="28" fill="#000"><path d="M16.400 12.600c0-2.400 2-3.500 2.100-3.600-1.200-1.700-3-1.900-3.600-2-1.500-.2-3 .9-3.800.9-.8 0-2-.9-3.300-.9-1.700 0-3.300 1-4.100 2.500-1.800 3.100-.5 7.700 1.300 10.200.9 1.200 1.900 2.600 3.300 2.600 1.300-.1 1.800-.8 3.400-.8 1.600 0 2 .8 3.400.8 1.400 0 2.300-1.200 3.100-2.500 1-1.400 1.400-2.800 1.400-2.900-.1 0-2.800-1.100-2.800-4.300zM13.900 5.300c.7-.9 1.200-2.100 1.100-3.300-1 0-2.300.7-3 1.600-.7.8-1.200 2-1.100 3.200 1.200.1 2.300-.6 3-1.500z"/></svg><span><small>Download on the</small><b>App Store</b></span></span></div>
<div class="hm-appimg"><img src="{{ asset('assets') }}/img/app.jpg" alt="Saffron Table app" loading="lazy"></div></div></section>

<section class="hm-faq"><div><div class="hm-fl">{{ Cms::t('faq_label') }}</div><h2>{{ Cms::t('faq_title') }}</h2><div class="sub">{{ Cms::t('faq_sub') }}</div></div>
<div class="hm-qs">@foreach(Cms::faqs() as $n => $q)<details {{ $n ? '' : 'open' }}><summary>{{ $q->question }}</summary><div class="cms-faq-a">{!! Cms::fixLinks($q->answer ?? '') !!}</div></details>@endforeach </div></section>
<script>document.querySelectorAll('.hm-qs details').forEach(function(d){d.addEventListener('toggle',function(){if(d.open)document.querySelectorAll('.hm-qs details').forEach(function(o){if(o!==d)o.open=false})})})</script>
@include('partials.blocks', ['page' => 'home', 'pos' => 'bottom'])
@endsection
