<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>SAFFRON TABLE Kitchen Operations</title><link rel="stylesheet" href="{{ asset('assets/style.css') }}"><link rel="stylesheet" href="{{ asset('assets/ops-kitchen.css') }}"><link rel="stylesheet" href="{{ asset('assets/ops.css') }}"></head><body>
<header class="top"><div><div class="brand">SAFFRON TABLE <span style="color:var(--gold)">/ KITCHEN</span></div><div class="sub">Kitchen Display &amp; Production Control</div></div><div class="topright"><a class="ops-back" href="{{ session('admin') ? url('admin') : url('admin/login') }}">← {{ session('admin') ? 'Back to Admin' : 'Admin Login' }}</a><span class="sub">Kitchen supervisor workspace</span><a class="logout" href="{{ url('kitchen/logout') }}">Logout</a></div></header>
<main class="wrap">@if(!empty($err))<div class="note" style="margin:10px 0;padding:12px;border:1px solid #ff6b6b;color:#ff6b6b">{{ $err }}</div>@endif<div class="welcome"><div><h1>Kitchen Operations</h1><div class="sub">Monitor preparation, staff assignments and order deadlines.</div></div><div class="sub">Updated {{ date('d M Y · h:i A') }}</div></div>
<section class="stats"><div class="stat"><span>Today's orders</span><b>{{ (int) $stats['total'] }}</b></div><div class="stat"><span>Waiting to start</span><b>{{ count($by['confirmed']) }}</b></div><div class="stat"><span>Currently cooking</span><b>{{ count($by['preparing']) }}</b></div><div class="stat"><span>Ready for admin</span><b>{{ count($by['ready']) }}</b></div></section>
<section class="kq"><style>.kq{display:grid;grid-template-columns:repeat(3,minmax(0,1fr)) 1.6fr;gap:12px;margin:0 0 18px}.kq>div{background:#121519;border:1px solid #2a3038;border-radius:14px;padding:15px 17px}.kq span{display:block;font-size:11px;letter-spacing:.5px;text-transform:uppercase;color:#a3adb8}.kq b{display:block;font-size:26px;margin-top:6px}.kq .ok{color:#69c69a}.kq .bad{color:#e1847b}.kq .rules p{margin:6px 0 0;font-size:12px;line-height:1.55;color:#a3adb8}.kq .rules strong{color:#e2c18b}@media(max-width:900px){.kq{grid-template-columns:1fr 1fr}}</style>
<div><span>Ready on time today</span><b class="ok">{{ $readyToday ? ($readyToday - $lateToday).' / '.$readyToday : '—' }}</b></div>
<div><span>Late today</span><b class="{{ $lateToday ? 'bad' : 'ok' }}">{{ $lateToday }}</b></div>
<div><span>Overdue right now</span><b class="{{ $overdueNow ? 'bad' : 'ok' }}">{{ $overdueNow }}</b></div>
<div class="rules"><span>Kitchen promise rules</span><p>The first ready-by time you set on an order is locked. <strong>Up to {{ \App\Support\Ops::LATE_APOLOGY_MAX }} min late:</strong> apology only. <strong>{{ \App\Support\Ops::LATE_APOLOGY_MAX + 1 }}-{{ \App\Support\Ops::LATE_PENALTY_MAX }} min:</strong> penalty. Always assign a chef and supervisor.</p></div></section>
<section class="board">
@foreach(['confirmed' => 'NEW ORDERS', 'preparing' => 'IN PREPARATION', 'ready' => 'READY FOR ADMIN'] as $status => $label)
<div class="column"><div class="colhead"><h2>{{ $label }}</h2><span class="count">{{ count($by[$status]) }} orders</span></div>
@if(!$by[$status])<div class="empty">No orders in this section.</div>@endif
@foreach($by[$status] as $o)
@php $late = $status !== 'ready' && (int) $o['elapsed'] >= 30; @endphp
<article class="order {{ $late ? 'late' : '' }}"><div style="display:flex;justify-content:space-between;gap:10px"><h3>Order #{{ $o['id'] }}@if(($o['source'] ?? '') === 'sweets') <span class="tag" style="background:#4a1d22;color:#f4c9cf">🍬 SWEETS</span>@endif</h3><span class="tag">{{ strtoupper($o['order_type'] ?? 'delivery') }}</span></div>
<div class="meta">{{ $o['name'] ?: 'Customer' }} · Received {{ date('h:i A', strtotime($o['created'])) }} · {{ (int) $o['elapsed'] }} min elapsed</div>
<div class="items">{{ $o['items'] }}</div>
@if($o['note'])<div class="note">Special instructions: {{ $o['note'] }}</div>@endif
<div class="small">Chef: {{ $o['chef_name'] ?: 'Not assigned' }} · Supervisor: {{ $o['supervisor_name'] ?: 'Not assigned' }}</div>
@if($status !== 'ready')
@php $kLate = !empty($o['promised_prep_eta_at']) ? max(0, (int) ceil((time() - strtotime($o['promised_prep_eta_at'])) / 60)) : 0; @endphp
<form class="assign" method="post" action="{{ url('kitchen') }}">@csrf<input type="hidden" name="id" value="{{ $o['id'] }}"><input type="hidden" name="action" value="assign">
<label>Assign chef<select name="chef"><option value="0">Select kitchen staff</option>@foreach($chefs as $c)<option value="{{ $c['id'] }}" @selected($o['kitchen_staff_id'] == $c['id'])>{{ $c['name'] }}</option>@endforeach</select></label>
<label>Kitchen supervisor<select name="supervisor"><option value="0">Select supervisor</option>@foreach($sups as $sp)<option value="{{ $sp['id'] }}" @selected($o['kitchen_supervisor_id'] == $sp['id'])>{{ $sp['name'] }}</option>@endforeach</select></label>
@if(empty($o['promised_prep_eta_at']))<label>Promise ready in (minutes)<input type="number" name="prep_eta" min="5" max="180" value="25"></label><button class="btn secondary">Save staff &amp; promise</button>
@else<button class="btn secondary">Save staff</button>@endif</form>
@if(!empty($o['promised_prep_eta_at']))
<div class="small">Promised ready by {{ date('h:i A', strtotime($o['promised_prep_eta_at'])) }}@if($kLate > 0) · <b style="color:#ff6b6b">{{ $kLate }} min late @if($kLate > 5) (penalty zone)@endif</b>@endif</div>
<form class="assign" method="post" action="{{ url('kitchen') }}">@csrf<input type="hidden" name="id" value="{{ $o['id'] }}"><input type="hidden" name="action" value="prep_revise">
<label>Revise target (minutes from now)<input type="number" name="prep_eta" min="1" max="180" value="10"></label><label>Reason (required)<input type="text" name="reason" maxlength="200" placeholder="e.g. gas problem, item out of stock" required></label><button class="btn secondary">Update target</button></form>
@endif
@endif
@if($status === 'confirmed')
<form method="post" action="{{ url('kitchen') }}">@csrf<input type="hidden" name="id" value="{{ $o['id'] }}"><input type="hidden" name="action" value="start"><button class="btn">Start preparation</button></form>
@elseif($status === 'preparing')
<div class="small">Preparation target: {{ $o['prep_eta_at'] ? date('h:i A', strtotime($o['prep_eta_at'])) : 'Not set' }}</div>
<form method="post" action="{{ url('kitchen') }}">@csrf<input type="hidden" name="id" value="{{ $o['id'] }}"><input type="hidden" name="action" value="ready"><button class="btn green">Mark order ready</button></form>
@else
<div class="small" style="color:#7ed3a9">Completed by kitchen · Sent to Admin for handover approval</div>
@endif
</article>
@endforeach
</div>
@endforeach
</section></main>
@verbatim<script>var editing=false;document.addEventListener('input',function(){editing=true});setTimeout(function(){if(!editing)location.reload()},20000);</script>@endverbatim
</body></html>
