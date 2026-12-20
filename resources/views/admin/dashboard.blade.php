@extends('layouts.admin')
@push('head')<link rel="stylesheet" href="{{ asset('assets/ops-admin.css') }}">@endpush
@section('content')
<div class="admin-dashboard">
  <div class="admin-titlebar"><div><h1>Admin dashboard</h1><p>Your restaurant at a glance. Monitor sales, orders and daily operations.</p></div><div class="admin-date">Updated {{ date('d M Y · h:i A') }}</div></div>
  <div class="admin-section-title">Today's performance</div>
  <div class="admin-stats">
    <div class="admin-stat gold"><div class="stat-label">Today's revenue <span>Rs.</span></div><strong>Rs. {{ number_format($sales) }}</strong><small>Excludes cancelled orders</small></div>
    <div class="admin-stat"><div class="stat-label">Orders received</div><strong>{{ $today }}</strong><small>All orders placed today</small></div>
    <div class="admin-stat"><div class="stat-label">Average order value</div><strong>Rs. {{ number_format($avgOrder) }}</strong><small>Today's revenue ÷ orders</small></div>
    <div class="admin-stat green"><div class="stat-label">Completed today</div><strong>{{ $done }}</strong><small>Delivered and picked up</small></div>
  </div>
  <div class="admin-section-title">Live order operations</div>
  <div class="admin-stats">
    <div class="admin-stat red"><div class="stat-label">Needs verification</div><strong>{{ $pending }}</strong><small>Pending or received orders</small></div>
    <div class="admin-stat"><div class="stat-label">In kitchen</div><strong>{{ $kitchen }}</strong><small>Confirmed and preparing</small></div>
    <div class="admin-stat gold"><div class="stat-label">Ready for handover</div><strong>{{ $ready }}</strong><small>Ready for pickup or delivery</small></div>
    <div class="admin-stat green"><div class="stat-label">Out for delivery</div><strong>{{ $delivery }}</strong><small>Currently with delivery team</small></div>
  </div>
  <div class="admin-section-title" style="display:flex;justify-content:space-between;align-items:center">Service quality today <a href="{{ url('admin/late-report') }}" style="font-size:12px;font-weight:600;color:#e2c18b">Full late report →</a></div>
  <div class="admin-stats">
    <div class="admin-stat {{ $lateDelToday ? 'red' : 'green' }}"><div class="stat-label">Late deliveries</div><strong>{{ $lateDelToday }}</strong><small>of {{ $deliveredToday }} delivered today</small></div>
    <div class="admin-stat {{ $lateKitToday ? 'red' : 'green' }}"><div class="stat-label">Late kitchen orders</div><strong>{{ $lateKitToday }}</strong><small>Past the kitchen's promised time</small></div>
    <div class="admin-stat green"><div class="stat-label">Delivery on-time rate</div><strong>{{ $deliveredToday ? round(100 * ($deliveredToday - $lateDelToday) / $deliveredToday).'%' : '—' }}</strong><small>Measured from the promised time</small></div>
    <div class="admin-stat {{ $penPending ? 'gold' : '' }}"><div class="stat-label">Penalties to review</div><strong>{{ $penPending }}</strong><small>Approve or waive in Order Management</small></div>
  </div>
  <div class="admin-section-title">Quick access</div>
  <div class="admin-quick">
    <a href="{{ url('admin/inbox') }}?t=orders">Order management <span>Open →</span></a>
    <a href="{{ url('order-taken') }}">Order taking desk <span>Open →</span></a>
    <a href="{{ url('kitchen') }}" target="_blank">Kitchen workspace <span>Open ↗</span></a>
    <a href="{{ url('delivery') }}" target="_blank">Delivery workspace <span>Open ↗</span></a>
  </div>
  <div class="admin-lower">
    <section><div class="admin-section-title">Recent orders</div>
      <div class="admin-table-wrap"><table class="admin-table">
        <thead><tr><th>Order</th><th>Customer</th><th>Type</th><th>Total</th><th>Status</th><th>Placed</th></tr></thead>
        <tbody>
        @if(!$recent)<tr><td colspan="6">No orders have been placed yet.</td></tr>@endif
        @foreach($recent as $o)
          @php $sc = in_array($o['status'], ['delivered','picked_up']) ? 'done' : ($o['status'] === 'cancelled' ? 'cancel' : (in_array($o['status'], ['pending','received']) ? 'pending' : '')); @endphp
          <tr><td><b>#{{ (int) $o['id'] }}</b></td><td>{{ $o['name'] }}</td><td>{{ ucfirst($o['order_type'] ?? 'delivery') }}</td><td>Rs. {{ number_format($o['total']) }}</td><td><span class="admin-status {{ $sc }}">{{ strtoupper(str_replace('_', ' ', $o['status'])) }}</span></td><td>{{ date('h:i A', strtotime($o['created'])) }}</td></tr>
        @endforeach
        </tbody></table></div></section>
    <aside><div class="admin-section-title">Business snapshot</div>
      <div class="admin-panel"><h3>Last 7 days</h3>
        <div class="metric-line"><span>Revenue</span><b>Rs. {{ number_format($weekSales) }}</b></div>
        <div class="metric-line"><span>Orders</span><b>{{ $weekOrders }}</b></div>
        <div class="metric-line"><span>Active menu dishes</span><b>{{ $menuItems }}</b></div>
        <div class="metric-line"><span>Registered customers</span><b>{{ $customers }}</b></div>
        <div class="metric-line"><span>Cancelled today</span><b>{{ $cancelled }}</b></div>
      </div></aside>
  </div>
</div>
@endsection
