@extends('layouts.app')
@section('content')
<section class="wrap narrow"><h1>CREATE ACCOUNT</h1>@if($errors->any())<p class="ok" style="background:#3a1212;border-color:#a33">{{ $errors->first() }}</p>@endif
<form method="post" action="{{ url('register') }}">@csrf<input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;width:1px">
<input name="name" minlength="2" maxlength="100" placeholder="Full name" value="{{ old('name') }}" required>
<input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
<input name="phone" type="tel" pattern="[0-9+\- ]{7,20}" title="Enter a valid phone number" placeholder="Phone" value="{{ old('phone') }}" required>
<input type="password" name="password" minlength="6" placeholder="Password (min 6 characters)" required>
<button class="pill solid">REGISTER</button></form>
<p class="c" style="margin:6px 0">or</p><a class="pill gbtn" style="color:#000" href="{{ url('google-login') }}"><b style="color:#4285f4">G</b> CONTINUE WITH GOOGLE</a>
<p>Already have an account? <a href="{{ url('login') }}"><u>Login</u></a></p></section>
@endsection
