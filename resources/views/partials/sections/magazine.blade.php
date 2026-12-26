@php($side = $articles->where('is_featured', false)->take(2))
<section id="magazine" style="padding-top:14px"><div class="wrap">
  <div class="mag-head">
    <div>
      <div class="en">MAHOORA · BEAUTY JOURNAL</div>
      <h2>مجله <em>زیبایی</em> ماهورا</h2>
      <p>{{ setting('magazine_lead') }}</p>
    </div>
    <div class="head-tools">
      <div class="tabs"><button class="on">همه</button><button>مراقبت مو</button><button>ناخن</button><button>آرایش</button></div>
      <a class="view-all" href="#magazine" style="color:var(--pink2)">همه مقاله‌ها ←</a>
    </div>
  </div>
  <div class="mag-grid">
    @if ($featured)
      <article class="mag-big">
        <img src="{{ asset('images/'.$featured->image) }}" alt="{{ $featured->title }}">
        <div class="shade"></div>
        <span class="badge">✦ مقاله ویژه</span>
        <div class="body">
          <span class="chip">{{ $featured->category }}</span>
          <h3>{{ $featured->title }}</h3>
          <p>{{ $featured->excerpt }}</p>
          <div class="mag-meta"><span>◷ {{ fa_num($featured->read_minutes) }} دقیقه مطالعه</span><span>▦ {{ $featured->published_on }}</span>
            <button class="btn-white" data-toast="مقاله به‌زودی منتشر می‌شود">خواندن مقاله ←</button></div>
        </div>
      </article>
    @endif
    <div class="mag-side">
      @foreach ($side as $article)
        <article class="mag-small{{ $loop->first ? ' on' : '' }}">
          <img src="{{ asset('images/'.$article->image) }}" alt="{{ $article->title }}">
          <div class="body"><span class="cat">{{ $article->category }}</span>
            <h3>{{ $article->title }}</h3>
            <p>{{ $article->excerpt }}</p>
            <div class="foot"><span class="meta"><span>◷ {{ fa_num($article->read_minutes) }} دقیقه مطالعه</span><span>▦ {{ $article->published_on }}</span></span>
            <button class="go" aria-label="خواندن مقاله" data-toast="مقاله به‌زودی منتشر می‌شود">←</button></div>
          </div>
        </article>
      @endforeach
    </div>
  </div>
</div></section>
