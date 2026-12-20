@extends('layouts.admin')
@section('content')
<h1>Order Management</h1><p>Order flow: Order Taking → Admin → Kitchen → Admin → Delivery / Pickup.</p>
<table><tr><th>Order</th><th>Customer</th><th>Type</th><th>Items</th><th>Total</th><th>Payment</th><th>Status</th><th>Actions</th></tr>
@foreach($rows as $r)
@php $id = (int) $r['id']; $st = $r['status']; $ty = $r['order_type'] ?? 'delivery'; $pm = $r['payment_method'] ?? 'cod'; $ps = $r['payment_status'] ?? 'unpaid'; $payOk = $pm === 'cod' || $ps === 'paid'; @endphp
<tr><td>#{{ $id }}@if(($r['source'] ?? '') === 'sweets') <b style="color:#f4c9cf">🍬 SWEETS</b>@endif<br>{{ $r['created'] }}</td>
<td>{{ $r['name'] }}<br><a href="tel:{{ preg_replace('/[^0-9+]/', '', $r['phone']) }}" style="color:#7fb2ff">📞 {{ $r['phone'] }}</a><br>{{ $r['address'] }}</td><td>{{ strtoupper($ty) }}</td><td>{!! nl2br(e($r['items'])) !!}</td><td>Rs. {{ number_format($r['total']) }}</td><td>@if($pm === 'online')<b>ONLINE · {{ strtoupper($ps) }}</b>@if(!empty($r['payment_ref']))<br>Txn: {{ $r['payment_ref'] }}@endif @else COD @endif</td>
<td><b>{{ strtoupper(str_replace('_', ' ', $st)) }}</b>
@if($st === 'out_for_delivery')
@if(!empty($r['rider_name']))<br><small>Rider: {{ $r['rider_name'] }}@if(!empty($r['rider_phone'])) · <a href="tel:{{ preg_replace('/[^0-9+]/', '', $r['rider_phone']) }}" style="color:#7fb2ff">📞 {{ $r['rider_phone'] }}</a>@endif</small>@endif
@if(!empty($r['eta_at']))
@php $s = (int) $r['eta_left']; @endphp
<br><small>Arrives by {{ date('h:i A', strtotime($r['eta_at'])) }}</small>
<br>@if($s < 0)<b style="color:#ff6b6b">⚠ LATE by {{ max(1, intdiv(abs($s), 60)) }} min</b>@else<b style="color:#6bd48b">{{ (int) ceil($s / 60) }} min left</b>@endif
@else<br><small style="color:#f0b429">ETA not set yet</small>@endif
@elseif(in_array($st, ['confirmed','preparing']) && !empty($r['prep_eta_at']))
@php $s = (int) $r['prep_left']; @endphp
<br><small>Ready by {{ date('h:i A', strtotime($r['prep_eta_at'])) }}</small>
<br>@if($s < 0)<b style="color:#ff6b6b">⚠ OVERDUE by {{ max(1, intdiv(abs($s), 60)) }} min</b>@else<b style="color:#6bd48b">{{ (int) ceil($s / 60) }} min left</b>@endif
@elseif($st === 'delivered' && !empty($r['delivered_at']))
<br><small>Delivered {{ date('h:i A', strtotime($r['delivered_at'])) }}</small>
@if((int) ($r['late_minutes'] ?? 0) > 0)
<br><b style="color:#ff6b6b">Late {{ (int) $r['late_minutes'] }} min</b>
@if((int) ($r['penalty_amount'] ?? 0) > 0)<br><small>Penalty Rs. {{ number_format($r['penalty_amount']) }} ({{ $r['penalty_status'] }})</small>@else<br><small>Apology only, no penalty</small>@endif
@if(!empty($r['late_reason']))<br><small>Reason: {{ $r['late_reason'] }}</small>@endif
@elseif(($r['late_level'] ?? '') === 'on_time' && !empty($r['promised_eta_at']))<br><small style="color:#6bd48b">On time</small>
@endif
@endif</td>
<td><form method="post" action="{{ url('admin/inbox') }}?t=orders">@csrf<input type="hidden" name="id" value="{{ $id }}">
@if($pm === 'online' && $ps === 'submitted' && $st !== 'cancelled')<button class="pill sm" name="action" value="pay_ok">Mark Paid</button><button class="pill sm" name="action" value="pay_reject">Reject Payment</button>@endif
@if($st === 'out_for_delivery')<button class="pill sm" name="action" value="extend_eta">+10 min</button>@endif
@if(in_array($st, ['confirmed','preparing']))<button class="pill sm" name="action" value="extend_prep">+10 min</button>@endif
@if($st === 'received' && $payOk)<button class="pill sm" name="action" value="send_kitchen">Send to Kitchen</button>@endif
@if($st === 'received' && !$payOk)<small>Waiting for payment</small>@endif
@if($st === 'ready' && $ty === 'delivery')<button class="pill sm" name="action" value="dispatch">Approve for Delivery</button>@endif
@if($st === 'ready' && $ty === 'pickup')<button class="pill sm" name="action" value="pickup_ready">Approve for Pickup</button>@endif
@if($st === 'pickup_ready')<button class="pill sm" name="action" value="picked_up">Mark Collected</button>@endif
@if(($r['penalty_status'] ?? '') === 'pending')<button class="pill sm" name="action" value="penalty_approve" onclick="return confirm('Approve penalty of Rs. {{ (int) $r['penalty_amount'] }}?')">Approve penalty</button><button class="pill sm" name="action" value="penalty_waive">Waive</button>@endif
@if(($r['kitchen_penalty_status'] ?? '') === 'pending')<button class="pill sm" name="action" value="kpenalty_approve" onclick="return confirm('Approve KITCHEN penalty of Rs. {{ (int) $r['kitchen_penalty_amount'] }}?')">Approve kitchen penalty</button><button class="pill sm" name="action" value="kpenalty_waive">Waive kitchen</button>@endif
@if(!in_array($st, ['delivered','picked_up','cancelled']))<button class="pill sm" name="action" value="cancel">Cancel</button>@endif
</form></td></tr>
@endforeach</table>
<script>setTimeout(function(){location.reload()},60000)</script>
@endsection
