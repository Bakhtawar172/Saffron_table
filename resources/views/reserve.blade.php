@extends('layouts.app')
@section('content')
<section class="wrap narrow"><h1>{{ \App\Support\Cms::t('reserve_title') }}</h1>
@if(\App\Support\Cms::t('reserve_intro'))<p>{!! nl2br(\App\Support\Cms::md(\App\Support\Cms::t('reserve_intro'))) !!}</p>@endif
@if(session('ok'))<p class="ok">{{ \App\Support\Cms::t('reserve_thanks') }}@if(session('ok_email')) We also sent a confirmation to your email.@endif</p>@endif
@if($errors->any())<p class="ok" style="background:#3a1212;border-color:#a33">{{ $errors->first() }}</p>@endif
<form method="post" action="{{ url('reserve') }}">@csrf<input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;width:1px">
<input name="name" minlength="2" maxlength="100" placeholder="Full name" value="{{ old('name') }}" required><input name="phone" type="tel" pattern="[0-9+\- ]{7,20}" title="Enter a valid phone number" placeholder="Phone (WhatsApp / SMS updates)" value="{{ old('phone') }}" required>
<input name="email" type="email" maxlength="120" placeholder="Email (to receive booking updates)" value="{{ old('email', $userEmail ?? '') }}">
<select name="branch">@foreach($branches as $n)<option @selected(old('branch') === $n)>{{ $n }}</option>@endforeach</select>
<div class="row"><input type="date" name="date" min="{{ $today }}" value="{{ old('date') }}" required><input type="time" name="time" value="{{ old('time') }}" required><input type="number" name="guests" min="1" max="200" value="{{ old('guests', 2) }}" required></div>
<textarea name="note" maxlength="1000" placeholder="Special request (optional)">{{ old('note') }}</textarea><button class="pill solid">SUBMIT</button></form></section>
@endsection
