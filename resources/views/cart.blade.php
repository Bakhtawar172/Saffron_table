@extends('layouts.app')
@section('content')
<section class="wrap narrow"><h1>YOUR CART</h1>
@if(session('placed'))
  <div class="ok"><b>Your order has been placed successfully!</b><br>Order #{{ session('placed') }} is now in the restaurant queue.</div>
  <p><a class="pill solid" href="{{ url('my-orders') }}">TRACK MY ORDER</a> <a class="pill" href="{{ url('menu') }}">CONTINUE BROWSING</a></p>
@elseif($rows->isEmpty())
  <p>Your cart is empty.</p><p><a class="pill solid" href="{{ url('menu') }}">BROWSE MENU</a></p>
@else
  <table class="ct">
  @php $total = 0; @endphp
  @foreach($rows as $r)
    @php $q = $cart[$r->id]; $total += $r->price * $q; @endphp
    <tr><td><b>{{ $r->name }}</b><br>Rs. {{ number_format($r->price) }}</td>
    <td><form method="post" action="{{ url('cart/update') }}" class="qf">@csrf<input type="hidden" name="id" value="{{ $r->id }}"><input type="number" name="q" value="{{ $q }}" min="0" max="50"><button class="pill sm">UPDATE</button></form></td>
    <td>Rs. {{ number_format($r->price * $q) }}</td>
    <td><form method="post" action="{{ url('cart/update') }}">@csrf<input type="hidden" name="id" value="{{ $r->id }}"><input type="hidden" name="q" value="0"><button class="pill sm">✕</button></form></td></tr>
  @endforeach
  </table>
  <h2 style="text-align:right;font-size:30px">TOTAL: Rs. {{ number_format($total) }}</h2>
  <h3>Checkout</h3>
  @if($errors->any())<p class="ok" style="background:#3a1212;border-color:#a33">{{ $errors->first() }}</p>@endif
  @if(!$user)
    <p>Please <a href="{{ url('login') }}"><u>login</u></a> or <a href="{{ url('register') }}"><u>create an account</u></a> to place your order.</p>
  @else
    <form method="post" action="{{ url('cart/order') }}">@csrf
      <input name="name" placeholder="Full name" value="{{ old('name', $user->name) }}" required>
      <input name="phone" placeholder="Phone" value="{{ old('phone', $user->phone) }}" required>
      <label>Order type</label>
      <select name="order_type" onchange="var d=this.value==='delivery',a=this.form.address;a.style.display=d?'':'none';a.required=d">
        <option value="delivery">Delivery</option><option value="pickup">Pickup from restaurant</option>
      </select>
      <input name="address" placeholder="Delivery address" value="{{ old('address') }}" required>
      <textarea name="note" placeholder="Special instructions (optional)">{{ old('note') }}</textarea>
      <label>Payment method</label>
      <select name="payment_method">
        <option value="cod">Cash on delivery / pickup</option>
        <option value="online">Pay online (card / JazzCash / Easypaisa)</option>
      </select>
      <button class="pill solid">PLACE ORDER</button>
    </form>
  @endif
@endif
</section>
@endsection
