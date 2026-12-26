<section id="discount" style="padding-top:6px"><div class="wrap">
  <div class="disc-grid slider" id="discGrid">
    <div class="disc-banner">
      <span class="mini">{{ setting('discount_mini') }}</span>
      <h2>{{ setting('discount_title') }}</h2>
      <p>{{ setting('discount_text') }}</p>
      <small style="color:#ffb9d2;font-size:12px">زمان باقی‌مانده تا پایان کمپین</small>
      <div class="countdown" id="countdown" aria-label="شمارش معکوس">
        <div><b data-cd="d">۰۳</b><small>روز</small></div>
        <div><b data-cd="h">۱۲</b><small>ساعت</small></div>
        <div><b data-cd="m">۴۵</b><small>دقیقه</small></div>
        <div><b data-cd="s">۲۰</b><small>ثانیه</small></div>
      </div>
      <a class="btn-white" href="{{ route('search') }}">مشاهده همه ←</a>
    </div>
    @foreach ($discount as $product)
      <x-product-card :product="$product" />
    @endforeach
  </div>
</div></section>
