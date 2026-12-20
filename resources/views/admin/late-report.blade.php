@extends('layouts.admin')
@push('head')<link rel="stylesheet" href="{{ asset('assets/ops-admin.css') }}">
<style>
.lr h2,.lr h3{text-transform:none;text-align:left;letter-spacing:0}
.lr-tools{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.lr-tools a,.lr-tools button{display:inline-flex;align-items:center;justify-content:center;min-width:38px;height:38px;padding:0 13px;border:1px solid #2a3038;border-radius:10px;background:#171c22;color:#e8ebef;font:inherit;font-size:13px;font-weight:700;cursor:pointer}
.lr-tools a:hover,.lr-tools button:hover{border-color:#d8b477;color:#e2c18b}
.lr-tools input[type=month]{height:38px;border-radius:10px;padding:0 10px;font:inherit;font-size:13px;color-scheme:dark}
.lr-rules{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin-top:14px}
.lr-rule{background:#121519;border:1px solid #2a3038;border-left:4px solid #69c69a;border-radius:12px;padding:13px 16px}
.lr-rule.warn{border-left-color:#e9c987}.lr-rule.bad{border-left-color:#e1847b}
.lr-rule b{display:block;font-size:13px}.lr-rule span{display:block;margin-top:4px;font-size:12px;color:#a3adb8;line-height:1.5}
.lr-tabs{display:flex;gap:6px;margin:30px 0 4px;border-bottom:1px solid #2a3038}
.lr-tab{padding:12px 20px;background:none;border:0;border-bottom:3px solid transparent;color:#a3adb8;font:inherit;font-size:14px;font-weight:700;cursor:pointer;margin-bottom:-1px}
.lr-tab.on{color:#e2c18b;border-bottom-color:#d8b477}
.lr-tab em{font-style:normal;background:#40351f;color:#e9c987;border-radius:20px;padding:2px 8px;font-size:11px;margin-left:6px}
.lr-pane{display:none}.lr-pane.on{display:block}
.lr-bar{display:flex;align-items:center;gap:9px}.lr-bar i{display:block;width:70px;height:6px;border-radius:9px;background:#252b32;overflow:hidden}.lr-bar i u{display:block;height:100%;text-decoration:none;background:#69c69a}.lr-bar.mid i u{background:#e9c987}.lr-bar.low i u{background:#e1847b}
.lr .admin-table{min-width:760px}.lr .admin-table td.n,.lr .admin-table th.n{text-align:right}
.lr .admin-status.warn{background:#40351f;color:#e9c987}.lr .admin-status.bad{background:#402523;color:#ef9b91}.lr .admin-status.ok{background:#173a2b;color:#83d6a9}.lr .admin-status.dim{background:#242b33;color:#a3adb8}
.lr-act{display:flex;gap:6px;flex-wrap:wrap}.lr-act button{border:1px solid #2a3038;background:#171c22;color:#e8ebef;border-radius:8px;padding:6px 11px;font:inherit;font-size:12px;font-weight:700;cursor:pointer}
.lr-act button.go{border-color:#7a6a3f;color:#e2c18b}.lr-act button:hover{border-color:#d8b477}
.lr-empty{padding:26px;text-align:center;color:#8e9aa6;font-size:13px}
.lr-sub{font-size:15px;font-weight:800;margin:26px 0 12px;display:flex;justify-content:space-between;align-items:baseline;gap:10px}.lr-sub small{font-weight:500;color:#8e9aa6;font-size:12px}
@media(max-width:800px){.lr-rules{grid-template-columns:1fr}}
</style>@endpush
@section('content')
@php
  $apo = \App\Support\Ops::LATE_APOLOGY_MAX; $pen = \App\Support\Ops::LATE_PENALTY_MAX;
  $pct = fn ($v) => $v === null ? '—' : ((int) $v).'%';
  $pendCount = (int) ($dt['pending'] ?? 0) + (int) ($kt['pending'] ?? 0);
  $pendRs = (int) ($dt['pending_rs'] ?? 0) + (int) ($kt['pending_rs'] ?? 0);
  $apprRs = (int) ($dt['approved_rs'] ?? 0) + (int) ($kt['approved_rs'] ?? 0);
  $tone = fn ($v) => $v === null ? 'green' : ((int) $v >= 90 ? 'green' : ((int) $v >= 75 ? 'gold' : 'red'));
  $barc = fn ($v) => (int) $v >= 90 ? '' : ((int) $v >= 75 ? 'mid' : 'low');
@endphp
<div class="admin-dashboard lr">
  <div class="admin-titlebar"><div><h1>Late delivery &amp; kitchen report</h1><p>Who was late, by how much, and what penalty is due. Month of {{ date('F Y', strtotime($month.'-01')) }}.</p></div>
    <form method="get" class="lr-tools"><a href="?month={{ $prev }}" title="Previous month">←</a><input type="month" name="month" value="{{ $month }}"><button>Show</button><a href="?month={{ $next }}" title="Next month">→</a></form></div>

  <div class="admin-stats">
    <div class="admin-stat {{ $tone($dt['ontime_pct'] ?? null) }}"><div class="stat-label">Delivery on-time</div><strong>{{ $pct($dt['ontime_pct'] ?? null) }}</strong><small>{{ (int) ($dt['late_orders'] ?? 0) }} late of {{ (int) ($dt['deliveries'] ?? 0) }} deliveries</small></div>
    <div class="admin-stat {{ $tone($kt['ontime_pct'] ?? null) }}"><div class="stat-label">Kitchen on-time</div><strong>{{ $pct($kt['ontime_pct'] ?? null) }}</strong><small>{{ (int) ($kt['late_orders'] ?? 0) }} late of {{ (int) ($kt['orders_made'] ?? 0) }} orders prepared</small></div>
    <div class="admin-stat {{ $pendCount ? 'gold' : '' }}"><div class="stat-label">Awaiting your decision</div><strong>{{ $pendCount }}</strong><small>Rs. {{ number_format($pendRs) }} in pending penalties</small></div>
    <div class="admin-stat red"><div class="stat-label">Approved penalties</div><strong>Rs. {{ number_format($apprRs) }}</strong><small>Delivery + kitchen this month</small></div>
  </div>

  <div class="lr-rules">
    <div class="lr-rule"><b>0 – {{ $apo }} min late</b><span>Apology message to the customer. No penalty.</span></div>
    <div class="lr-rule warn"><b>{{ $apo + 1 }} – {{ $pen }} min late</b><span>Penalty: Rs. {{ \App\Support\Ops::PENALTY_RS }} delivery · Rs. {{ \App\Support\Ops::KITCHEN_PENALTY_RS }} kitchen. Admin approves or waives.</span></div>
    <div class="lr-rule bad"><b>Over {{ $pen }} min late</b><span>Penalty: Rs. {{ \App\Support\Ops::SEVERE_PENALTY_RS }} delivery · Rs. {{ \App\Support\Ops::KITCHEN_SEVERE_PENALTY_RS }} kitchen. Admin reviews.</span></div>
  </div>

  <div class="lr-tabs">
    <button type="button" class="lr-tab on" data-tab="del">Delivery team @if(count($late))<em>{{ count($late) }} late</em>@endif</button>
    <button type="button" class="lr-tab" data-tab="kit">Kitchen team @if(count($klate))<em>{{ count($klate) }} late</em>@endif</button>
  </div>

  @foreach(['del' => ['Delivery', [['Riders', $riders, 'Deliveries'], ['Delivery supervisors', $sups, 'Deliveries']], $late, false], 'kit' => ['Kitchen', [['Chefs', $kchefs, 'Orders made'], ['Kitchen supervisors', $ksups, 'Orders made']], $klate, true]] as $key => [$team, $groups, $log, $isKit])
  <div class="lr-pane {{ $key === 'del' ? 'on' : '' }}" id="pane-{{ $key }}">
    @foreach($groups as [$gTitle, $list, $cLabel])
      <div class="lr-sub">{{ $gTitle }} <small>Counted from the time each order was promised</small></div>
      <div class="admin-table-wrap"><table class="admin-table">
        <thead><tr><th>Name</th><th class="n">{{ $cLabel }}</th><th class="n">Late</th><th>On-time</th><th class="n">Avg late</th><th class="n">Approved penalties</th><th class="n">Awaiting decision</th></tr></thead>
        <tbody>
        @if(!$list)<tr><td colspan="7" class="lr-empty">No {{ strtolower($gTitle) }} recorded this month. Assign one on each order so their performance is counted.</td></tr>@endif
        @foreach($list as $r)
          <tr><td><b>{{ $r['name'] }}</b></td><td class="n">{{ (int) ($r['deliveries'] ?? $r['orders_made']) }}</td><td class="n">{{ (int) $r['late_orders'] }}</td>
          <td><div class="lr-bar {{ $barc($r['ontime_pct']) }}"><i><u style="width:{{ (int) $r['ontime_pct'] }}%"></u></i>{{ (int) $r['ontime_pct'] }}%</div></td>
          <td class="n">{{ $r['avg_late'] ? $r['avg_late'].' min' : '—' }}</td>
          <td class="n">@if((int) $r['penalties'])Rs. {{ number_format($r['penalty_total']) }} <span style="color:#8e9aa6">({{ (int) $r['penalties'] }})</span>@else — @endif</td>
          <td class="n">@if((int) $r['pending'])<span class="admin-status warn">{{ (int) $r['pending'] }} pending</span>@else — @endif</td></tr>
        @endforeach
        </tbody></table></div>
    @endforeach

    <div class="lr-sub">{{ $team }} late orders <small>Newest first</small></div>
    <div class="admin-table-wrap"><table class="admin-table">
      <thead><tr><th>Order</th><th>{{ $isKit ? 'Promised ready' : 'Promised arrival' }}</th><th>{{ $isKit ? 'Marked ready' : 'Delivered' }}</th><th>Late by</th><th>{{ $isKit ? 'Chef' : 'Rider' }}</th><th>Supervisor</th><th>Reason given</th><th>Outcome</th><th></th></tr></thead>
      <tbody>
      @if(!$log)<tr><td colspan="9" class="lr-empty">No late {{ strtolower($team) }} orders this month.</td></tr>@endif
      @foreach($log as $r)
        @php
          $mins = (int) ($isKit ? $r['kitchen_late_minutes'] : $r['late_minutes']);
          $amt = (int) ($isKit ? $r['kitchen_penalty_amount'] : $r['penalty_amount']);
          $st = $isKit ? $r['kitchen_penalty_status'] : $r['penalty_status'];
          $why = $isKit ? $r['kitchen_late_reason'] : $r['late_reason'];
          $when1 = $isKit ? $r['promised_prep_eta_at'] : $r['promised_eta_at'];
          $when2 = $isKit ? $r['ready_at'] : $r['delivered_at'];
        @endphp
        <tr><td><b>#{{ (int) $r['id'] }}</b></td><td>{{ date('d M · h:i A', strtotime($when1)) }}</td><td>{{ date('d M · h:i A', strtotime($when2)) }}</td>
        <td><span class="admin-status {{ $mins > $pen ? 'bad' : ($mins > $apo ? 'warn' : 'dim') }}">{{ $mins }} MIN</span></td>
        <td>{{ $isKit ? ($r['chef'] ?: '—') : ($r['rider'] ?: '—') }}</td><td>{{ $r['supervisor'] ?: '—' }}</td><td style="max-width:220px">{{ $why ?: '—' }}</td>
        <td>@if($amt === 0)<span class="admin-status dim">APOLOGY ONLY</span>@elseif($st === 'pending')<span class="admin-status warn">Rs. {{ number_format($amt) }} · PENDING</span>@elseif($st === 'approved')<span class="admin-status bad">Rs. {{ number_format($amt) }} · APPROVED</span>@else<span class="admin-status ok">WAIVED</span>@endif</td>
        <td>@if($st === 'pending')<form method="post" action="{{ url('admin/inbox') }}?t=orders" class="lr-act">@csrf<input type="hidden" name="id" value="{{ (int) $r['id'] }}"><input type="hidden" name="back" value="late-report"><input type="hidden" name="month" value="{{ $month }}"><button class="go" name="action" value="{{ $isKit ? 'kpenalty_approve' : 'penalty_approve' }}" onclick="return confirm('Approve this penalty of Rs. {{ $amt }}?')">Approve</button><button name="action" value="{{ $isKit ? 'kpenalty_waive' : 'penalty_waive' }}">Waive</button></form>@endif</td></tr>
      @endforeach
      </tbody></table></div>
  </div>
  @endforeach
</div>
<script>document.querySelectorAll('.lr-tab').forEach(function(b){b.onclick=function(){document.querySelectorAll('.lr-tab').forEach(function(x){x.classList.toggle('on',x===b)});document.querySelectorAll('.lr-pane').forEach(function(p){p.classList.toggle('on',p.id==='pane-'+b.dataset.tab)});}});</script>
@endsection
