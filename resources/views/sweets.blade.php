@extends('layouts.sweets')
@section('content')
@php
  $simg = function ($f, $alt) {
    if (! $f || ! is_file(public_path('uploads/'.$f))) return '<span class="noimg">'.e($alt).'</span>';
    return '<img src="'.e(asset('uploads/'.$f)).'" alt="'.e($alt).'" loading="lazy">';
  };
  $arr = '<svg viewBox="0 0 16 16" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M2 8h12M9 3l5 5-5 5"/></svg>';
@endphp
<section class="s-cats">@foreach($cats as $c)@if($c->image)<a href="#shop" data-go="{{ $c->id }}"><span class="circ">{!! $simg($c->image, $c->name) !!}</span><span class="lbl">{{ $c->name }}</span></a>@endif @endforeach</section>

<section class="s-story" id="story"><div class="s-copy"><div class="s-kick">SAFFRON SWEETS</div><h1>What started in our kitchen is now here to sweeten your day!</h1><p>Saffron Sweets is our fictional demo mithai shop: fresh cakes, traditional sweets and nimko made in small batches. Browse the curated selection and add your favourites to the cart.</p><a class="s-link" href="#shop">MEET THE BAKERS {!! $arr !!}</a></div>
<div class="s-slider"><div class="s-slides"><div class="sl on"><img src="{{ asset('assets/img/sweets-hero.jpg') }}" alt="Saffron Table celebration cake"></div>@if($second)<div class="sl">{!! $simg($second->image, $second->name) !!}</div>@endif</div><div class="s-dots"><i class="on"></i>@if($second)<i></i>@endif</div></div></section>

<section class="s-shop" id="shop" data-start="{{ (int) $start }}"><h2>Shop our crowd-pleasers</h2>
@if(request()->has('added'))<div class="s-flash">Added to your cart. <a href="{{ url('sweets/cart') }}">View cart &amp; checkout →</a></div>@endif
<div class="s-tabs">@foreach($tabs as $t)<button type="button" data-cat="{{ $t->id }}"@if($t->id == $first) class="on"@endif>{{ strtoupper($t->name) }}</button>@endforeach</div>
<div class="s-grid">@foreach($items as $it)<div class="s-item" data-cat="{{ $it->category_id }}"><div class="tile">{!! $simg($it->image, $it->name) !!}</div><h3>{{ $it->name }}</h3>
@if($it->price > 0)<p>Rs. {{ number_format($it->price) }}</p><form class="s-add" method="post" action="{{ url('sweets/cart/add') }}">@csrf<input type="hidden" name="id" value="{{ $it->id }}"><input type="hidden" name="cat" value="{{ $it->category_id }}"><button type="submit">ADD TO CART</button></form>
@else<a class="s-ask" href="{{ url('contact') }}?type=custom">Ask for price</a>@endif</div>@endforeach</div>
<p class="s-empty" hidden>Fresh batches are on their way. <a href="{{ url('contact') }}?type=custom">Place a custom order</a> or visit us in store.</p></section>
@endsection
@push('scripts')
@verbatim<script>
var tabs=[].slice.call(document.querySelectorAll('.s-tabs button')),cards=[].slice.call(document.querySelectorAll('.s-item')),empty=document.querySelector('.s-empty');
function show(id){var n=0;tabs.forEach(function(b){b.classList.toggle('on',b.dataset.cat==id)});cards.forEach(function(c){var m=c.dataset.cat==id;c.hidden=!m;if(m)n++});empty.hidden=n>0}
tabs.forEach(function(b){b.onclick=function(){show(b.dataset.cat)}});
document.querySelectorAll('[data-go]').forEach(function(a){a.addEventListener('click',function(){show(a.dataset.go)})});
show(document.getElementById('shop').dataset.start);
document.querySelectorAll('.s-add').forEach(function(f){f.addEventListener('submit',function(ev){if(!window.fetch)return;ev.preventDefault();var b=f.querySelector('button');b.disabled=true;fetch(f.action,{method:'POST',body:new FormData(f),headers:{'X-Requested-With':'fetch'},credentials:'same-origin'}).then(function(r){return r.json()}).then(function(d){b.disabled=false;if(d&&d.ok){document.getElementById('scount').textContent=d.count;b.textContent='ADDED \u2713';setTimeout(function(){b.textContent='ADD TO CART'},1400)}else{f.submit()}}).catch(function(){f.submit()})})});
var sl=[].slice.call(document.querySelectorAll('.s-slides .sl')),dots=[].slice.call(document.querySelectorAll('.s-dots i')),k=0;
if(sl.length>1)setInterval(function(){k=(k+1)%sl.length;sl.forEach(function(s,i){s.classList.toggle('on',i===k)});dots.forEach(function(d,i){d.classList.toggle('on',i===k)})},4500);
</script>@endverbatim
@endpush
