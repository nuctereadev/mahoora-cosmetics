@extends('layouts.app')

@section('title', $product->name.' | '.setting('site_name'))
@section('description', $product->description ?: $product->name)

@section('content')
  <section class="page-sec"><div class="wrap">
    <div class="crumbs">
      @foreach ($crumbs as $crumb)
        @if (! empty($crumb['url']))
          <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a> <span>/</span>
        @else
          <span>{{ $crumb['label'] }}</span>
        @endif
      @endforeach
    </div>

    <div class="pd">
      <div class="pd-img">
        <img src="{{ asset('images/'.($product->image ?: 'p-01.jpg')) }}" alt="{{ $product->name }}">
      </div>
      <div class="pd-info">
        <div class="brand-line">
          <b>{{ $product->brand?->name }}</b>
          <span>☆ {{ $product->rating }} ({{ fa_num($product->reviews) }} نظر)</span>
          <span>کد: {{ fa_num($product->id) }}</span>
        </div>
        <h1>{{ $product->name }}</h1>
        <p class="desc">{{ $product->description ?: 'محصول اصل با ضمانت اصالت؛ ارسال بسته‌بندی ایمن به سراسر کشور.' }}</p>

        <div class="pd-price">
          <div class="now">{{ toman($product->price) }} <small>تومان</small></div>
          @if ($product->old_price)
            <s>{{ toman($product->old_price) }}</s>
            <span class="off">{{ fa_num($product->discount) }}٪ تخفیف</span>
          @endif
        </div>

        <div class="pd-meta">
          <span>دسته‌بندی: <b>{{ $product->category?->name }}</b></span>
          <span>موجودی: <b>{{ $product->stock > 0 ? 'موجود در انبار' : 'ناموجود' }}</b></span>
          <span>{{ $product->has_shades ? 'این محصول در ۲۰ رنگ موجود است.' : 'یک رنگ' }}</span>
        </div>

        <div class="pd-actions">
          <div class="qty-pick">
            <button type="button" class="qstep" data-step="-1" aria-label="کاهش تعداد">−</button>
            <input id="pdQty" type="number" name="qty" value="1" min="1" max="{{ max(1, min(20, $product->stock)) }}" aria-label="تعداد">
            <button type="button" class="qstep" data-step="1" aria-label="افزایش تعداد">+</button>
          </div>
          <button class="btn-pink add-btn" data-name="{{ $product->name }}" data-qty="pdQty" data-url="{{ route('cart.add', $product) }}" @disabled($product->stock < 1)>افزودن به سبد خرید</button>
          <button type="button" class="pd-fav heart" data-id="{{ $product->id }}" aria-label="افزودن به علاقه‌مندی‌ها" title="افزودن به علاقه‌مندی‌ها">♡</button>
          <a class="btn-ghost" href="{{ $product->category ? route('category', $product->category) : route('home') }}">دیدن محصولات مشابه</a>
        </div>
        <ul class="trust-row">
          <li><b>✓</b><span>ضمانت اصالت کالا</span></li>
          <li><b>▶</b><span>ارسال سریع به سراسر کشور</span></li>
          <li><b>↺</b><span>۷ روز ضمانت بازگشت</span></li>
        </ul>
        <div class="pd-note">{{ setting('free_shipping_note') }} · ضمانت اصالت همه کالاها</div>
      </div>
    </div>

    @if ($related->count())
      <div class="pd-related">
        <h2>محصولات مرتبط</h2>
        <div class="prod-grid listing">
          @foreach ($related as $item)
            <x-product-card :product="$item" />
          @endforeach
        </div>
      </div>
    @endif
  </div></section>
@endsection
