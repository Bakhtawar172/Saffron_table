@extends('layouts.admin')
@section('content')
<h1>{{ ucfirst($t) }}</h1>
<table>
@if($rows)<tr>@foreach(array_keys($rows[0]) as $c)@if($c != 'id')<th>{{ $c }}</th>@endif @endforeach<th></th></tr>@else<tr><td>Nothing yet.</td></tr>@endif
@foreach($rows as $r)
<tr>@foreach($r as $k => $v)@if($k != 'id')<td>{!! nl2br(e($v)) !!}</td>@endif @endforeach
<td><form method="post" action="{{ url('admin/inbox') }}?t={{ $t }}">@csrf
@if($t === 'reservations')<input type="hidden" name="id" value="{{ $r['id'] }}"><button class="pill sm" name="st" value="confirmed">Confirm</button><button class="pill sm" name="st" value="cancelled">Cancel</button>@endif
<button class="pill sm" name="del" value="{{ $r['id'] }}" onclick="return confirm('Delete?')">Delete</button></form></td></tr>
@endforeach</table>
@endsection
