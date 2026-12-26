@extends('layouts.app')

@section('title', $title.' | '.setting('site_name'))

@section('content')
  <div class="page-head"><div class="wrap">
    <div class="crumbs">
      @foreach ($crumbs as $i => $crumb)
        @if (! empty($crumb['url']))
          <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a> <span>/</span>
        @else
          <span>{{ $crumb['label'] }}</span>
        @endif
      @endforeach
    </div>
    <div class="en" style="text-align:right">MAHOORA · SHOP</div>
    <h1>{{ $title }}</h1>
    @if (! empty($subtitle))<p>{{ $subtitle }}</p>@endif
  </div></div>

  <section class="page-sec"><div class="wrap">
    @if ($products->count())
      <div class="prod-grid listing">
        @foreach ($products as $product)
          <x-product-card :product="$product" :new="$product->is_new" />
        @endforeach
      </div>
    @else
      <div class="empty">
        <h2>محصولی پیدا نشد</h2>
        <p>عبارت دیگری امتحان کن یا از دسته‌بندی‌ها یکی را انتخاب کن.</p>
        <a class="btn-pink" href="{{ route('home') }}" style="margin-top:14px">بازگشت به خانه</a>
      </div>
    @endif
  </div></section>
@endsection
