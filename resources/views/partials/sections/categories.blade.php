<section id="categories"><div class="wrap">
  <div class="sec-head">
    <div class="en">MAHOORA · SHOP BY CATEGORY</div>
    <h2>دسته‌بندی‌های محبوب ماهورا</h2>
    <p>هر دسته با زیرمجموعه‌هایش؛ سریع‌تر به محصول دلخواهت برس.</p>
  </div>
  <div class="tabs-wrap"><div class="tabs" data-tabs="catGrid">
    <button class="on" data-f="all">همه</button><button data-f="makeup">آرایشی</button>
    <button data-f="care">مراقبتی</button><button data-f="kids">کودک</button>
  </div></div>
  <div class="cat-grid slider" id="catGrid">
    @foreach ($categories as $category)
      <a class="cat-card{{ $loop->first ? ' on' : '' }}" href="{{ route('category', $category) }}" data-cat="{{ $category->filter }}" data-name="{{ $category->name }}">
        <img loading="lazy" src="{{ asset('images/'.$category->image) }}" alt="{{ $category->name }}">
        <h3>{{ $category->name }} <span>←</span></h3><p>{{ $category->subtitle }}</p>
      </a>
    @endforeach
  </div>
</div></section>
