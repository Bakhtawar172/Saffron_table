<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>SAFFRON TABLE · Delivery Control</title><link rel="stylesheet" href="{{ asset('assets/ops-delivery.css') }}"><link rel="stylesheet" href="{{ asset('assets/ops.css') }}"></head><body>
<header class="top"><div><div class="brand">SAFFRON TABLE <span style="color:var(--gold)">/ DELIVERY CONTROL</span></div><div class="muted">Dispatch, rider coordination &amp; customer ETA</div></div><nav class="links"><a class="link" href="{{ url('admin') }}">Admin</a><a class="link" href="{{ url('admin/staff') }}">Staff &amp; Roles</a><a class="link" href="{{ url('delivery/logout') }}">Logout</a></nav></header>
<main class="wrap">
<div class="intro"><div><h1>Delivery Operations</h1><div class="muted">Assign riders, set or revise ETAs, and confirm successful handovers.</div></div><div class="muted">{{ date('l, d M Y · h:i A') }}</div></div>
<section class="stats"><div class="stat"><span>Delivery orders today</span><b>{{ $today }}</b></div><div class="stat"><span>Active deliveries</span><b>{{ count($active) }}</b></div><div class="stat"><span>Delivered today</span><b>{{ $done }}</b></div><div class="stat"><span>Need rider / ETA</span><b>{{ $unassigned }}</b></div></section>
@if(!empty($err))<div class="card" style="border:1px solid #ff6b6b;color:#ff6b6b;padding:12px;margin-bottom:14px">{{ $err }}</div>@endif
<div class="layout"><section><div style="display:flex;justify-content:space-between;align-items:center;margin:0 0 14px"><div><h2 style="margin:0">Active Dispatch Queue</h2><span class="muted">{{ count($active) }} orders currently with delivery</span></div></div>
@if(!$active)<div class="empty"><h3>No active deliveries</h3>Orders approved by Admin for delivery will appear here.</div>
@else
@foreach($active as $o)
@php
  $lateMin = !empty($o['promised_eta_at']) ? max(0, (int) ceil((time() - strtotime($o['promised_eta_at'])) / 60)) : 0;
  $left = $o['eta_at'] ? (int) ceil((strtotime($o['eta_at']) - time()) / 60) : null;
  $late = $left !== null && $left <= 0;
  $items = array_filter(array_map('trim', explode("\n", (string) $o['items'])));
  $time = fn ($v) => $v ? date('h:i A', strtotime($v)) : '—';
@endphp
<article class="card dc">
<div class="dc-head"><div><h2>Order #{{ $o['id'] }}@if(($o['source'] ?? '') === 'sweets') <span class="pill" style="background:#4a1d22;color:#f4c9cf">🍬 SWEETS</span>@endif</h2><span class="muted">Out for delivery</span>@if($lateMin > 0) <b style="color:#ff6b6b">⚠ {{ $lateMin }} min past promised time @if($lateMin > 5) · penalty zone @endif</b>@endif</div>
<div class="dc-eta{{ $late ? ' late' : '' }}">@if($left === null)<b>Not set</b><span>Set an arrival time below</span>@elseif($late)<b>Due now</b><span>Expected {{ $time($o['eta_at']) }}</span>@else<b>{{ $left }} min left</b><span>Arrives by {{ $time($o['eta_at']) }}</span>@endif</div></div>
<div class="dc-grid">
<div class="dc-box"><h3>Customer</h3><p><b>{{ $o['name'] ?: 'Customer' }}</b><br><a href="tel:{{ $o['phone'] }}">{{ $o['phone'] }}</a><br>{{ $o['address'] }}</p><a target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query={{ urlencode($o['address']) }}">Open in Maps ↗</a></div>
<div class="dc-box"><h3>Order items</h3><ul>@foreach($items as $line)<li>{{ $line }}</li>@endforeach</ul><div class="dc-total"><span>Cash to collect</span><b>Rs. {{ number_format($o['total']) }}</b></div>@if($o['note'])<p class="muted">Note: {{ $o['note'] }}</p>@endif</div>
</div>
@if(empty($o['promised_eta_at']))
<form method="post" action="{{ url('delivery') }}" class="dc-form"><h3>Dispatch: rider &amp; promised arrival time</h3>@csrf<input type="hidden" name="id" value="{{ $o['id'] }}">
<div class="dc-fields"><label class="field">Rider<select name="rider"><option value="0">Select rider</option>@foreach($riders as $r)<option value="{{ $r['id'] }}" @selected($o['delivery_staff_id'] == $r['id'])>{{ $r['name'] }}</option>@endforeach</select></label>
<label class="field">Supervisor<select name="supervisor"><option value="0">Select supervisor</option>@foreach($sups as $sp)<option value="{{ $sp['id'] }}" @selected($o['delivery_supervisor_id'] == $sp['id'])>{{ $sp['name'] }}</option>@endforeach</select></label>
<label class="field">Promise arrival in (minutes)<input type="number" name="eta" min="5" max="180" value="20" required></label></div>
<p class="muted" style="margin:6px 0">This time is the customer's promise. It is recorded and cannot be changed later.</p>
<button class="btn primary" name="action" value="dispatch">Dispatch &amp; tell customer</button></form>
@else
<form method="post" action="{{ url('delivery') }}" class="dc-form"><h3>Rider &amp; supervisor</h3>@csrf<input type="hidden" name="id" value="{{ $o['id'] }}">
<div class="dc-fields"><label class="field">Rider<select name="rider"><option value="0">Select rider</option>@foreach($riders as $r)<option value="{{ $r['id'] }}" @selected($o['delivery_staff_id'] == $r['id'])>{{ $r['name'] }}</option>@endforeach</select></label>
<label class="field">Supervisor<select name="supervisor"><option value="0">Select supervisor</option>@foreach($sups as $sp)<option value="{{ $sp['id'] }}" @selected($o['delivery_supervisor_id'] == $sp['id'])>{{ $sp['name'] }}</option>@endforeach</select></label></div>
<button class="btn primary" name="action" value="assign">Save rider &amp; supervisor</button></form>
<form method="post" action="{{ url('delivery') }}" class="dc-form"><h3>Revise customer arrival time</h3>@csrf<input type="hidden" name="id" value="{{ $o['id'] }}">
<div class="dc-fields"><label class="field">Arrives in (minutes from now)<input type="number" name="eta" min="1" max="180" value="{{ $left !== null && $left > 0 ? min(180, max(1, $left)) : 10 }}" required></label>
<label class="field">Reason (required)<input type="text" name="reason" maxlength="200" placeholder="e.g. heavy traffic, customer asked to wait" required></label></div>
<p class="muted" style="margin:6px 0">Promised time was {{ $time($o['promised_eta_at']) }}. Lateness is always counted from that time.</p>
<button class="btn" name="action" value="eta">Update customer ETA</button></form>
@endif
<div class="dc-foot"><span class="muted">Dispatched at {{ $time($o['dispatched_at']) }}</span>
<form method="post" action="{{ url('delivery') }}" onsubmit="return confirm('Confirm this order has been delivered to the customer?')">@csrf<input type="hidden" name="id" value="{{ $o['id'] }}"><button class="btn green" name="action" value="delivered">✓ Mark as delivered</button></form></div>
</article>
@endforeach
@endif
</section>
<aside><section class="panel"><h2 style="margin-top:0">Delivery Team</h2><p class="meta">Manage active riders and supervisors from Admin → Staff &amp; Roles. Assignments are recorded against each order.</p><p class="meta">Average planned ETA today</p><div style="font-size:30px;font-weight:800">{{ (int) $etaAvg }} <small class="muted" style="font-size:13px">minutes</small></div><a class="link" href="{{ url('admin/staff') }}" style="display:inline-block;margin-top:12px">Manage staff</a></section>
<section class="panel"><h2 style="margin-top:0">Late Deliveries Today</h2>@if(!$lateToday)<p class="meta">No completed deliveries yet today.</p>@else<table><tr><th>Rider</th><th>Delivered</th><th>Late</th></tr>@foreach($lateToday as $lt)<tr><td>{{ $lt['name'] }}</td><td>{{ $lt['delivered'] }}</td><td>{{ (int) $lt['late'] }}</td></tr>@endforeach</table>@endif<p class="meta">Up to 5 min late: apology only. 6-7 min: penalty. Admin approves penalties.</p></section>
<section class="panel"><h2 style="margin-top:0">Delivered Today</h2>@if(!$recent)<p class="meta">No completed deliveries yet today.</p>@else<table><tr><th>Order</th><th>Customer</th><th>Time</th></tr>@foreach($recent as $r)<tr><td>#{{ $r['id'] }}</td><td>{{ $r['name'] }}</td><td>{{ date('h:i A', strtotime($r['delivered_at'])) }}</td></tr>@endforeach</table>@endif</section></aside></div></main>
@verbatim<script>var editing=false;document.addEventListener('input',function(){editing=true});setInterval(function(){if(!editing)location.reload()},20000)</script>@endverbatim
</body></html>
