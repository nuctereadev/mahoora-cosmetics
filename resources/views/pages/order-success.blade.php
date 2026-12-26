@extends('layouts.app')

@section('title', 'سفارش ثبت شد | '.setting('site_name'))

@section('content')
  <section class="page-sec"><div class="wrap">
    <div class="success">
      <div class="tick">✓</div>
      <h1>سفارش شما ثبت شد</h1>
      <p style="color:var(--muted);margin-top:6px">همکاران ماهورا برای تأیید سفارش با شما تماس می‌گیرند.</p>
      <div class="num">{{ $order->number }}</div>

      <div class="order-box">
        <div class="order-line"><span>نام گیرنده</span><b>{{ $order->customer_name }}</b></div>
        <div class="order-line"><span>شماره تماس</span><b dir="ltr">{{ $order->phone }}</b></div>
        <div class="order-line"><span>نشانی</span><b>{{ $order->city }}، {{ $order->address }}</b></div>
        @foreach ($order->items as $item)
          <div class="order-line"><span>{{ $item->name }} × {{ fa_num($item->qty) }}</span><b>{{ toman($item->total) }} تومان</b></div>
        @endforeach
        <div class="order-line"><span>ارسال</span><b>{{ $order->shipping === 0 ? 'رایگان' : toman($order->shipping).' تومان' }}</b></div>
        <div class="order-line"><span>مبلغ نهایی</span><b>{{ toman($order->total) }} تومان</b></div>
        <div class="order-line"><span>وضعیت</span><b>{{ $order->status_label }}</b></div>
      </div>

      <div style="margin-top:20px;display:flex;gap:10px;justify-content:center;flex-wrap:wrap">
        <a class="btn-pink" href="{{ route('home') }}">ادامه خرید</a>
        <a class="btn-ghost" href="{{ route('cart.index') }}">سبد خرید</a>
      </div>
    </div>
  </div></section>
@endsection
