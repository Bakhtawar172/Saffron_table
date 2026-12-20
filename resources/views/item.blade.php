@extends('layouts.app')
@section('content')
@php
  $stars = fn ($a) => str_repeat('★', (int) round($a)).str_repeat('☆', 5 - (int) round($a));
@endphp
<section class="wrap story"><div class="media sq">{!! \App\Support\Site::pic($it->image, 'ph', $it->name) !!}</div><div>
  <h1>{{ $it->name }}</h1>
  @if($reviews->count())<p class="stars">{{ $stars($avg) }} <small>{{ number_format($avg, 1) }} ({{ $reviews->count() }} reviews)</small></p>@endif
  <p>{{ $it->description }}</p>
  @if($it->price > 0)
    <h3>Rs. {{ number_format($it->price) }}</h3>
    <form method="post" action="{{ url('cart/add') }}">@csrf<input type="hidden" name="id" value="{{ $it->id }}"><button class="pill solid">ADD TO CART</button></form>
    @if(session('added'))<p class="ok" style="margin-top:14px">Added to your cart. <a href="{{ url('cart') }}"><u>View cart</u></a></p>@endif
  @endif
  <p style="margin-top:22px"><a href="{{ url('menu') }}"><u>← Back to menu</u></a></p>
</div></section>
<section class="wrap narrow"><h2>REVIEWS</h2>
@if(session('msg'))<p class="ok">{{ session('msg') }}</p>@endif
@if($errors->any())<p class="ok" style="background:#3a1212;border-color:#a33">{{ $errors->first() }}</p>@endif
@if($can)
  <form method="post" action="{{ url('item/'.$it->id.'/review') }}">@csrf
    <select name="rating">@for($i = 5; $i >= 1; $i--)<option value="{{ $i }}">{{ $stars($i) }} ({{ $i }})</option>@endfor</select>
    <textarea name="comment" placeholder="Tell others about this dish" required>{{ old('comment') }}</textarea>
    <button class="pill solid">SUBMIT REVIEW</button>
  </form>
@elseif(!$user)
  <p><a href="{{ url('login') }}"><u>Login</u></a> to review. Only customers whose order was delivered can review a dish.</p>
@else
  <p>You can review this dish after an order containing it has been delivered.</p>
@endif
@foreach($reviews as $r)
  <div class="rev"><b>{{ $r->name }}</b> <span class="stars">{{ $stars($r->rating) }}</span><p>{!! nl2br(e($r->comment)) !!}</p></div>
@endforeach
@if($reviews->isEmpty())<p>No reviews yet.</p>@endif
</section>
@endsection
