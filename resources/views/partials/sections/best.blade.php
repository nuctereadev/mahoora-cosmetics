<section class="best" id="best"><div class="wrap">
  <div class="sec-head">
    <div>
      <div class="en">MAHOORA · BEST SELLERS OF THE WEEK</div>
      <h2>پرفروش‌های این هفته</h2>
      <p>محبوب‌ترین انتخاب‌های خریداران ماهورا؛ اصل و با ضمانت اصالت.</p>
    </div>
    <div class="head-tools">
      <div class="tabs" data-tabs="bestGrid">
        <button class="on" data-f="all">همه</button><button data-f="makeup">آرایشی</button>
        <button data-f="skin">مراقبت پوست</button><button data-f="hair">مراقبت مو</button>
      </div>
      <a class="view-all" href="{{ route('search') }}">مشاهده همه ←</a>
    </div>
  </div>
  <div class="prod-grid slider" id="bestGrid">
    @foreach ($best as $product)
      <x-product-card :product="$product" />
    @endforeach
  </div>
</div></section>
