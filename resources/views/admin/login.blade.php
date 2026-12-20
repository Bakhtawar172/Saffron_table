<!DOCTYPE html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Login</title><link rel="stylesheet" href="{{ asset('assets/style.css') }}"></head><body>
<div class="wrap narrow"><h1>ADMIN LOGIN</h1>@if($err)<p class="ok" style="background:#3a1212;border-color:#a33">{{ $err }}</p>@endif
<form method="post" action="{{ url('admin/login') }}">@csrf<input name="u" placeholder="Username" required><input name="p" type="password" placeholder="Password" required><button class="pill solid">LOGIN</button></form></div></body></html>
