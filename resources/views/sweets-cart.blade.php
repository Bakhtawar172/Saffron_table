@extends('layouts.sweets')
@section('content')
<main class="sc-page"><h1>Your Sweets Cart</h1>
@if(session('placed'))
 <div class="sc-ok"><b>Your order has been placed successfully!</b><br>Order #{{ session('placed') }} has been sent to our order desk. You can follow its progress from your order tracking page.</div>
 <div class="sc-actions"><a class="s-btn" href="{{ url('my-orders') }}">TRACK MY ORDER</a><a class="s-btn alt" href="{{ url('sweets') }}#shop">CONTINUE SHOPPING</a></div>
@elseif($rows->isEmpty())
 @if($errors->any())<div class="sc-err">{{ $errors->first() }}</div>@endif
 <p class="sc-center" style="font-size:19px">Your cart is empty.</p><p class="sc-center"><a class="s-btn" href="{{ url('sweets') }}#shop">BROWSE SWEETS</a></p>
@else
 @if($errors->any())<div class="sc-err">{{ $errors->first() }}</div>@endif
 @php $tot = 0; @endphp
 <table class="sc-tbl">@foreach($rows as $r)@php $q = (int) $cart[$r->id]; $tot += $r->price * $q; @endphp<tr>
  <td style="width:84px">@if($r->image && is_file(public_path('uploads/'.$r->image)))<img src="{{ asset('uploads/'.$r->image) }}" alt="{{ $r->name }}">@endif</td>
  <td><div class="nm">{{ $r->name }}</div><div class="pr">Rs. {{ number_format($r->price) }}</div></td>
  <td><form method="post" action="{{ url('sweets/cart/set') }}" class="sc-qf">@csrf<input type="hidden" name="id" value="{{ $r->id }}"><input type="number" name="q" value="{{ $q }}" min="0" max="50"><button class="s-btn alt" style="height:42px;padding:0 14px">UPDATE</button></form></td>
  <td style="white-space:nowrap">Rs. {{ number_format($r->price * $q) }}</td>
  <td><form method="post" action="{{ url('sweets/cart/del') }}">@csrf<input type="hidden" name="id" value="{{ $r->id }}"><button class="sc-x" aria-label="Remove">✕</button></form></td></tr>@endforeach</table>
 <div class="sc-total">TOTAL: Rs. {{ number_format($tot) }}</div>
 @if(!$user)
  <p class="sc-center" style="font-size:18px;margin-top:30px">Please <a href="{{ url('login') }}"><u>login</u></a> or <a href="{{ url('register') }}"><u>create an account</u></a> to place your order.</p>
 @else
  <form class="sc-form" method="post" action="{{ url('sweets/cart/order') }}">@csrf<h3>Checkout</h3>
   <input name="name" placeholder="Full name" value="{{ old('name', $user->name) }}" required>
   <input name="phone" placeholder="Phone" value="{{ old('phone', $user->phone) }}" required>
   <label for="otype">Order type</label>
   <select name="order_type" id="otype"><option value="delivery" @selected(old('order_type') !== 'pickup')>Delivery</option><option value="pickup" @selected(old('order_type') === 'pickup')>Pickup from shop</option></select>
   <div id="addr"><input name="address" placeholder="Delivery address" value="{{ old('address') }}"></div>
   <textarea name="note" placeholder="Special instructions (optional)">{{ old('note') }}</textarea>
   <label>Payment method</label>
   <select name="payment_method">
        <option value="cod">Cash on delivery / pickup</option>
        <option value="online">Pay online (card / JazzCash / Easypaisa)</option>
   </select>
   <div class="sc-actions"><button class="s-btn">PLACE ORDER</button><a class="s-btn alt" href="{{ url('sweets') }}#shop">ADD MORE</a></div></form>
  @push('scripts')
  @verbatim<script>(function(){var s=document.getElementById('otype'),a=document.getElementById('addr'),i=a.querySelector('input');function f(){var d=s.value==='delivery';a.style.display=d?'block':'none';i.required=d}s.onchange=f;f()})()</script>@endverbatim
  @endpush
 @endif
@endif
</main>
@endsection
