@extends('layouts.app')
@section('content')
<section class="wrap narrow"><h1>LOGIN</h1>@if($errors->any())<p class="ok" style="background:#3a1212;border-color:#a33">{{ $errors->first() }}</p>@endif
<form method="post" action="{{ url('login') }}">@csrf
<input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
<input type="password" name="password" placeholder="Password" required>
<button class="pill solid">LOGIN</button></form>
<p class="c" style="margin:6px 0">or</p><a class="pill gbtn" style="color:#000" href="{{ url('google-login') }}"><b style="color:#4285f4">G</b> CONTINUE WITH GOOGLE</a>
<p>New here? <a href="{{ url('register') }}"><u>Create an account</u></a></p></section>
@endsection
