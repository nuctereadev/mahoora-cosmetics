@props(['product', 'new' => false])

<article class="prod" data-cat="{{ $product->filter }}">
  @if ($new)
    <span class="new-badge">✦ جدید</span>
  @endif
  <button class="heart" data-id="{{ $product->id }}" aria-label="افزودن {{ $product->name }} به علاقه‌مندی‌ها">♡</button>
  <a class="ph" href="{{ route('product', $product) }}"><img loading="lazy" src="{{ asset('images/'.($product->image ?: 'p-01.jpg')) }}" alt="{{ $product->name }}"></a>
  <div class="brand-row"><span class="brand">{{ $product->brand?->name }}</span><span class="rate">☆ {{ $product->rating }} <small>({{ fa_num($product->reviews) }})</small></span></div>
  <h3><a href="{{ route('product', $product) }}">{{ $product->name }}</a></h3>
  @if ($product->has_shades)
    <div class="shades"><i style="background:#c2185b"></i><i style="background:#d7a08a"></i><i style="background:#8d5a44"></i><span>+۲۰ رنگ</span></div>
  @else
    <div class="shades"></div>
  @endif
  <div class="price-row">
    <button class="add-btn" aria-label="افزودن به سبد خرید" data-name="{{ $product->name }}" data-url="{{ route('cart.add', $product) }}">{{-- bag icon --}}
      <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 8h14l-1.2 12H6.2L5 8Z"/><path d="M8.5 10V6.5a3.5 3.5 0 0 1 7 0V10"/></svg>
    </button>
    <div>
      @if ($product->old_price)
        <div class="old"><s>{{ toman($product->old_price) }}</s><span class="off">{{ fa_num($product->discount) }}٪</span></div>
      @else
        <div class="old">&nbsp;</div>
      @endif
      <div class="price">{{ toman($product->price) }} <small>تومان</small></div>
    </div>
  </div>
</article>
