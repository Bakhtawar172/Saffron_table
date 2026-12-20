@extends('layouts.admin')
@section('content')
<h1>Staff &amp; Responsibilities</h1><p style="color:#999">Create staff records and assign operational roles. Staff records appear in kitchen and delivery assignment lists.</p>
<div style="display:grid;grid-template-columns:minmax(260px,380px) 1fr;gap:22px;align-items:start">
<section class="stat"><h2>{{ $edit ? 'Edit Staff Member' : 'Add Staff Member' }}</h2>
<form method="post" action="{{ url('admin/staff') }}">@csrf<input type="hidden" name="id" value="{{ $edit['id'] ?? '' }}">
<label>Full name<input name="name" required value="{{ $edit['name'] ?? '' }}"></label>
<label>Role<select name="role">@foreach(['kitchen_supervisor'=>'Kitchen Supervisor','chef'=>'Chef','kitchen_assistant'=>'Kitchen Assistant','delivery_supervisor'=>'Delivery Supervisor','rider'=>'Delivery Rider','order_taker'=>'Order Taking Staff','order_taking_supervisor'=>'Order Taking Supervisor'] as $k => $v)<option value="{{ $k }}" @selected(($edit['role'] ?? '') === $k)>{{ $v }}</option>@endforeach</select></label>
<label>Phone<input name="phone" value="{{ $edit['phone'] ?? '' }}"></label><button class="pill solid">Save Staff</button></form></section>
<section><h2>Active Staff ({{ count($rows) }})</h2><table><tr><th>Name</th><th>Role</th><th>Phone</th><th>Actions</th></tr>
@foreach($rows as $r)<tr><td>{{ $r['name'] }}</td><td>{{ ucwords(str_replace('_', ' ', $r['role'])) }}</td><td>{{ $r['phone'] }}</td><td><a class="pill sm" href="{{ url('admin/staff') }}?edit={{ $r['id'] }}">Edit</a><form method="post" action="{{ url('admin/staff') }}" style="display:inline">@csrf<button class="pill sm" name="delete" value="{{ $r['id'] }}" onclick="return confirm('Deactivate this staff member?')">Deactivate</button></form></td></tr>@endforeach
</table></section></div>
@endsection
