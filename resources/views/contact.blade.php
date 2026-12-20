@extends('layouts.app')
@section('content')
@php $ic = [
 'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
 'phone' => '<path d="M5 4h4l2 5-2.500 1.500a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
 'pin' => '<path d="M12 21s7-6.200 7-11a7 7 0 0 0-14 0c0 4.800 7 11 7 11z"/><circle cx="12" cy="10" r="2.500"/>']; @endphp
<section class="ct-page"><div><h1>Contact</h1><p class="lead">Questions, feedback, or planning a visit? Send us a message and our team will be happy to help.</p>
<div class="ct-info">@foreach($rows as $r)<div class="ct-row"><div class="ct-ic"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">{!! $ic[$r[0]] !!}</svg></div><div><small>{{ $r[1] }}</small><span>{{ $r[2] }}</span></div></div>@endforeach</div></div>
<div>@if(session('ok'))<p class="ok" style="margin:0 0 22px">Message sent. Thank you — our team will be in touch shortly.</p>@endif
@if($errors->any())<p class="ok" style="background:#3a1212;border-color:#a33;margin:0 0 22px">{{ $errors->first() }}</p>@endif
<form method="post" action="{{ url('contact') }}" class="ct-form">@csrf<input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;width:1px"><div class="ct-two"><label>Name<input name="name" minlength="2" maxlength="100" value="{{ old('name') }}" required></label><label>Email<input type="email" name="email" value="{{ old('email') }}" required></label></div>
<label>Phone<input name="phone" type="tel" value="{{ old('phone') }}"></label><label>Message<textarea name="message" maxlength="5000" required>{{ old('message', $prefill) }}</textarea></label><button class="hm-pill">SEND MESSAGE</button></form></div></section>
@endsection
