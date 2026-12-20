@extends('layouts.app')
@section('content')
<section class="wrap narrow">
  <h1>PAY FOR ORDER #{{ $order->id }}</h1>

  @if($order->payment_status === 'paid')
    <div class="ok"><b>Payment received.</b> Thank you!</div>
    <p><a class="pill solid" href="{{ url('my-orders') }}">TRACK MY ORDER</a></p>

  @elseif($order->payment_status === 'submitted')
    <div class="ok"><b>We received your transaction ID ({{ $order->payment_ref }}).</b><br>
    We will verify your payment shortly and then start preparing your order.</div>
    <p><a class="pill solid" href="{{ url('my-orders') }}">TRACK MY ORDER</a></p>

  @else
    @if($order->payment_status === 'rejected')
      <p class="ok" style="background:#3a1212;border-color:#a33">We could not verify your last payment. Please check the transaction ID and submit it again.</p>
    @endif

    <h2 style="font-size:30px">Amount to pay: Rs. {{ number_format($order->total) }}</h2>

    <p>1. Send exactly <b>Rs. {{ number_format($order->total) }}</b> to any ONE of these accounts:</p>
    <ul>
    <ul>
        <li><b>JazzCash:</b> 0300-0000000 (Demo account title: Saffron Demo)</li>
        <li><b>Easypaisa:</b> 0300-0000000 (Demo account title: Saffron Demo)</li>
        <li><b>Bank:</b> Demo Bank, IBAN PK00DEMO0000000000000000 (Demo account title: Saffron Table Restaurant)</li>
    </ul>
    </ul>
    <p>2. Enter the <b>transaction ID</b> from your payment receipt below.</p>

    @if($errors->any())<p class="ok" style="background:#3a1212;border-color:#a33">{{ $errors->first() }}</p>@endif

    <form method="post" action="{{ url('pay/'.$order->id) }}">@csrf
      <input name="payment_ref" placeholder="Transaction ID" value="{{ old('payment_ref') }}" maxlength="60" required>
      <button class="pill solid">SUBMIT PAYMENT</button>
    </form>
    <p><small>Your order will only be sent to the kitchen after we verify the payment.</small></p>
  @endif
</section>
@endsection