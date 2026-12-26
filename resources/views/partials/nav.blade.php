<div class="nav-bar"><div class="wrap">
    <nav class="main" aria-label="دسته‌بندی‌ها">
      <a class="all" href="{{ route('home') }}#categories"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/></svg>همه دسته‌بندی‌ها</a>
      @foreach ($navCategories ?? \App\Models\Category::active()->take(6)->get() as $cat)
        <a href="{{ route('category', $cat) }}">{{ $cat->name }}</a>
      @endforeach
      <a href="{{ route('home') }}#brands">برندها</a>
      <a class="hot" href="{{ route('home') }}#discount">پیشنهادهای ویژه</a>
      <span class="spacer"></span><a href="{{ route('home') }}#magazine">مجله زیبایی</a>
    </nav>
</div></div>
