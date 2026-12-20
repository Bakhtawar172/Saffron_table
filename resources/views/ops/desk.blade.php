<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>SAFFRON TABLE · Order Desk</title><link rel="stylesheet" href="{{ asset('assets/ops-desk.css') }}"><link rel="stylesheet" href="{{ asset('assets/ops.css') }}"></head><body>
<header class="top"><div><div class="brand">SAFFRON TABLE <span style="color:var(--gold)">/ ORDER DESK</span></div><div class="muted">Customer order verification &amp; handoff</div></div><nav class="toplinks"><a class="link" href="{{ url('admin') }}">Admin</a><a class="link" href="{{ url('admin/inbox') }}?t=orders">All Orders</a><a class="link" href="{{ url('admin/logout') }}">Logout</a></nav></header>
<main class="wrap">
<div class="intro"><div><h1>Order Taking Dashboard</h1><div class="muted">Verify customer details, assign the order desk operator and forward orders to Admin.</div></div><div class="muted">Updated {{ date('d M Y · h:i A') }}</div></div>
<section class="stats"><div class="stat"><span>Orders received today</span><b>{{ $today }}</b></div><div class="stat"><span>Awaiting verification</span><b>{{ $pending }}</b></div><div class="stat"><span>Verified · awaiting Admin</span><b>{{ $verified }}</b></div><div class="stat"><span>Today's order value</span><b style="font-size:23px">Rs. {{ number_format($sales) }}</b></div></section>
<div class="toolbar"><div><h2 style="margin:0">Active Order Queue</h2><span class="muted">{{ count($rows) }} orders require desk attention</span></div><input class="search" id="search" placeholder="Search order, customer or phone…"></div>
@if(!$rows)<div class="empty"><h3>All clear</h3>No orders are waiting at the order-taking desk.</div>
@else
<section class="grid">
@foreach($rows as $o)
@php $ty = $o['order_type'] ?? 'delivery'; @endphp
<article class="card" data-search="{{ strtolower('#'.$o['id'].' '.$o['name'].' '.$o['phone']) }}"><div class="cardhead"><div><h2>Order #{{ $o['id'] }}@if(($o['source'] ?? '') === 'sweets') <span class="pill" style="background:#4a1d22;color:#f4c9cf;margin-left:6px;vertical-align:middle">🍬 SWEETS</span>@endif</h2><div class="meta">{{ $o['name'] ?: 'Guest customer' }} · {{ $o['phone'] }}</div></div><span class="pill {{ $o['status'] === 'received' ? 'verified' : '' }}">{{ $o['status'] === 'pending' ? 'NEW' : 'VERIFIED' }}</span></div>
<div class="meta"><b>{{ strtoupper($ty) }}</b> · {{ date('d M, h:i A', strtotime($o['created'])) }}<br>{{ $ty === 'delivery' ? 'Delivery address: ' : 'Pickup details: ' }}{{ $o['address'] ?: 'Not provided' }}</div>
<div class="items">{!! nl2br(e($o['items'])) !!}@if($o['note'])<br><b>Customer note:</b> {{ $o['note'] }}@endif</div><div class="total">Rs. {{ number_format($o['total']) }}</div><div class="meta">Desk operator: {{ $o['taker_name'] ?: 'Not assigned' }} · Supervisor: {{ $o['supervisor_name'] ?: 'Not assigned' }}</div>
<form method="post" action="{{ url('order-taken') }}">@csrf<input type="hidden" name="id" value="{{ $o['id'] }}">
<label class="field">Assign order-taking staff<select name="order_taker"><option value="0">Select operator</option>@foreach($staff as $s)<option value="{{ $s['id'] }}" @selected($o['order_taker_id'] == $s['id'])>{{ $s['name'] }}</option>@endforeach</select></label>
<label class="field">Assign order-taking supervisor<select name="supervisor"><option value="0">Select supervisor</option>@foreach($supervisors as $sp)<option value="{{ $sp['id'] }}" @selected($o['order_taking_supervisor_id'] == $sp['id'])>{{ $sp['name'] }}</option>@endforeach</select></label>
<div class="actions">@if($o['status'] === 'pending')<button class="btn primary" name="action" value="verify">Verify &amp; forward to Admin</button>@else<button class="btn" name="action" value="assign">Save staff assignment</button>@endif</div></form></article>
@endforeach
</section>
@endif
</main>
@verbatim<script>document.getElementById('search').addEventListener('input',function(e){var q=e.target.value.toLowerCase();document.querySelectorAll('[data-search]').forEach(function(c){c.hidden=!c.dataset.search.includes(q)})});setTimeout(function(){location.reload()},30000)</script>@endverbatim
</body></html>
