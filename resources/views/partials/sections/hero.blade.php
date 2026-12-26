@php($slide = $slides->first())
<section class="hero-sec"><div class="wrap"><div class="hero-wrap">
  <button class="arrow-btn prev" aria-label="اسلاید قبلی" data-slide="prev">→</button>
  <div class="hero">
    <span class="kicker">{{ setting('hero_kicker') }}</span>
    <div class="hero-in">
      <div class="hero-img"><img src="{{ asset('images/hero.jpg') }}" alt="{{ setting('hero_image_alt') }}"></div>
      <div class="hero-txt">
        <span class="tag"><b>جدید</b> {{ setting('hero_tag') }} <i></i></span>
        <h1 id="heroTitle">{!! $slide?->title ?? 'درخشش زمستانی<br>با کالکشن آرایش' !!}</h1>
        <p id="heroText">{{ $slide?->text }}</p>
        <div class="hero-cta">
          <a class="btn-white" href="#best">{{ setting('hero_cta') }}</a>
          <div class="hero-price"><small>شروع قیمت از</small><b>{{ $slide?->price_from }}</b> تومان</div>
        </div>
      </div>
    </div>
    <div class="hero-dots" id="heroDots">
      @foreach ($slides as $i => $s)
        <button class="{{ $loop->first ? 'on' : '' }}" aria-label="اسلاید {{ fa_num($i + 1) }}"><i></i></button>
      @endforeach
    </div>
  </div>
  <button class="arrow-btn next" aria-label="اسلاید بعدی" data-slide="next">←</button>
</div></div></section>
