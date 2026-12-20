@extends('layouts.admin')
@section('content')
<h1>Change Password</h1>@if($m)<p class="ok">{{ $m }}</p>@endif
<form method="post" action="{{ url('admin/password') }}" style="max-width:420px">@csrf<input type="password" name="old" placeholder="Current password" required><input type="password" name="new" placeholder="New password" required><button class="pill solid">UPDATE</button></form>
<h2 style="font-size:28px;margin-top:40px">Kitchen PIN</h2>
<form method="post" action="{{ url('admin/password') }}" style="max-width:420px">@csrf<input name="kpin" inputmode="numeric" pattern="\d{4,8}" placeholder="New kitchen PIN (4-8 digits)" required><button class="pill solid">SAVE PIN</button></form>
<h2 style="font-size:28px;margin-top:40px">Delivery PIN</h2>
<form method="post" action="{{ url('admin/password') }}" style="max-width:420px">@csrf<input name="dpin" inputmode="numeric" pattern="\d{4,8}" placeholder="New delivery PIN (4-8 digits)" required><button class="pill solid">SAVE PIN</button></form>
@endsection
