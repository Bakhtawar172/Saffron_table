@extends('layouts.admin')
@section('content')
@if(session('msg'))<p class="ok">{{ session('msg') }}</p>@endif
<h1>Reservations</h1>
<p style="color:#a3adb8;max-width:760px">When you press <b>Confirm</b> or <b>Cancel</b>, the customer is told automatically by email (if they gave an email). The <b>WhatsApp</b> and <b>SMS</b> buttons open a message that is already written — just press send.</p>
<style>.rs td{vertical-align:top;font-size:13px}.rs .st{display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;text-transform:uppercase}.st.pending{background:#4a3b12;color:#f1c85b}.st.confirmed{background:#123d2a;color:#5fd3a0}.st.cancelled{background:#4a1a18;color:#ff8d85}.rs .acts{display:flex;flex-wrap:wrap;gap:5px}.rs .small{color:#a3adb8;font-size:11px}</style>
<table class="rs">
@if(!$rows)<tr><td>Nothing yet.</td></tr>@else
<tr><th>#</th><th>Guest</th><th>Booking</th><th>Request</th><th>Status</th><th>Told customer</th><th></th></tr>
@foreach($rows as $r)
@php $stt = $r['status'] ?? 'pending'; @endphp
<tr>
<td>{{ $r['id'] }}<div class="small">{{ $r['created'] ?? '' }}</div></td>
<td><b>{{ $r['name'] }}</b><br>{{ $r['phone'] }}<br>{{ $r['email'] ?: 'no email' }}</td>
<td>{{ $r['branch'] }}<br>{{ $r['res_date'] }} · {{ $r['res_time'] }}<br>{{ $r['guests'] }} guests</td>
<td>{!! nl2br(e($r['note'])) !!}</td>
<td><span class="st {{ $stt }}">{{ $stt }}</span></td>
<td class="small">{{ $r['notified_at'] ?? '—' }}<br>{{ $r['notify_log'] ?? '' }}</td>
<td><form method="post" action="{{ url('admin/inbox') }}?t=reservations" class="acts">@csrf<input type="hidden" name="id" value="{{ $r['id'] }}">
<button class="pill sm" name="st" value="confirmed">Confirm</button><button class="pill sm" name="st" value="cancelled">Cancel</button>
@if($stt !== 'pending')<button class="pill sm" name="resend" value="{{ $r['id'] }}">Resend email</button>@endif
<button class="pill sm" name="del" value="{{ $r['id'] }}" onclick="return confirm('Delete this reservation?')">Delete</button></form>
@if($stt !== 'pending')@php $k = $stt === 'cancelled' ? 'cancelled' : 'confirmed'; @endphp
<div class="acts" style="margin-top:5px"><a class="pill sm" target="_blank" rel="noopener" href="{{ $r['wa_'.$k] }}">WhatsApp</a><a class="pill sm" href="{{ $r['sms_'.$k] }}">SMS</a></div>@else<div class="small" style="margin-top:5px">Confirm or cancel first, then WhatsApp / SMS buttons appear.</div>@endif</td>
</tr>
@endforeach @endif
</table>
@endsection
