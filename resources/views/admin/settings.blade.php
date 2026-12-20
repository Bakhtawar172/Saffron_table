@extends('layouts.admin')
@section('content')
@if(session('msg'))<p class="ok">{{ session('msg') }}</p>@endif
<h1>Site Settings</h1><form method="post" action="{{ url('admin/settings') }}" style="max-width:640px">@csrf
@foreach($rows as $r)<label>{{ ucfirst(str_replace('_', ' ', $r['k'])) }}<textarea name="s[{{ $r['k'] }}]">{{ $r['v'] }}</textarea></label>@endforeach
<button class="pill solid">SAVE</button></form>
@endsection
