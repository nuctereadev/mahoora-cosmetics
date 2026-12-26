<section id="new" style="padding-top:10px"><div class="wrap">
  <div class="sec-head">
    <div class="en">MAHOORA · NEW ARRIVALS</div>
    <h2>تازه‌های ماهورا</h2>
    <p>جدیدترین محصولاتی که به ویترین ماهورا اضافه شده‌اند.</p>
  </div>
  <div class="tabs-wrap"><div class="tabs" data-tabs="newGrid">
    <button class="on" data-f="all">همه</button><button data-f="makeup">آرایشی</button>
    <button data-f="skin">مراقبت پوست</button><button data-f="hair">مراقبت مو</button>
  </div></div>
  <div class="prod-grid slider" id="newGrid">
    @foreach ($fresh as $product)
      <x-product-card :product="$product" :new="true" />
    @endforeach
  </div>
  <div class="center"><a class="btn-outline" href="{{ route('search') }}">مشاهده همه محصولات جدید ←</a></div>
</div></section>
