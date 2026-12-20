@extends('layouts.app')
@section('content')
<section class="hm-light hm-loc" style="padding-bottom:80px"><div class="hm-wrap"><h2 class="hm-h2">OUR LOCATIONS</h2>
<div class="hm-grid3">@foreach($locations as $l)
@php $map = $l->map_url ?: 'https://www.google.com/maps/search/?api=1&query='.urlencode('Saffron Table '.$l->name.' '.$l->address); @endphp
<div><div class="hm-ph">{!! \App\Support\Site::pic($l->image, '', $l->name) !!}</div><h3>{{ $l->name }}</h3><p>{{ $l->address }}@if($l->phone)<br>{{ $l->phone }}@endif</p><a class="hm-pill dk wide" href="{{ $map }}" target="_blank" rel="noopener">GET DIRECTIONS <svg viewBox="0 0 12 12" width="12" height="12" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M2 10L10 2M4 2h6v6"/></svg></a></div>
@endforeach</div></div></section>
@endsection
