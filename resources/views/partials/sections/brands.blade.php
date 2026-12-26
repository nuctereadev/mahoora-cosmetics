<section id="brands"><div class="wrap">
  <div class="sec-head">
    <div class="en">MAHOORA · OUR BRANDS</div>
    <h2>برندهای محبوب ماهورا</h2>
    <p>خرید مستقیم از برندهای معتبر آرایشی و مراقبتی؛ همه اصل و با ضمانت اصالت.</p>
  </div>
  <div class="brands-box">
    <div class="brand-grid" id="brandGrid">
      @foreach ($brands as $brand)
        <a class="brand" href="{{ route('brand', $brand) }}" data-name="{{ $brand->name }}"><span>{{ $brand->name }}@if ($brand->subtitle)<small>{{ $brand->subtitle }}</small>@endif</span></a>
      @endforeach
    </div>
    <div class="center"><a class="btn-outline" href="{{ route('search') }}">مشاهده همه برندها ←</a></div>
  </div>
</div></section>
