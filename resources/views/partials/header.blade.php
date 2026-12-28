@php($cartCount = \App\Support\Cart::count())
<header>
  <div class="wrap">
    <div class="head-row">
      <a class="logo" href="{{ route('home') }}" aria-label="فروشگاه ماهورا">
        <span class="moon">☾</span>
        <span><span class="name">{{ setting('site_name') }}</span><small>{{ setting('site_tagline') }}</small></span>
      </a>
      <form class="search" id="searchForm" role="search" method="GET" action="{{ route('search') }}">
        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
        <input id="searchInput" name="q" value="{{ request('q') }}" type="search" placeholder="جست‌وجوی محصول، برند یا دغدغه پوستی..." aria-label="جست‌وجو">
      </form>
      <div class="head-actions">
        <a class="btn-login" href="{{ route('admin.login') }}">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 5-6 8-6s6.5 2 8 6"/></svg>
          <span>ورود | ثبت‌نام</span>
        </a>
        <button class="icon-btn" id="favBtn" aria-label="علاقه‌مندی‌ها">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20.5C6 16.5 3 13.3 3 9.6 3 6.8 5.1 5 7.6 5c1.7 0 3.4 1 4.4 2.5C13 6 14.7 5 16.4 5 18.9 5 21 6.8 21 9.6c0 3.7-3 6.9-9 10.9Z"/></svg>
          <span class="fav-badge" id="favCount" hidden>۰</span>
        </button>
        <a class="btn-cart" id="cartBtn" href="{{ route('cart.index') }}" aria-label="سبد خرید">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 8h14l-1.2 12H6.2L5 8Z"/><path d="M8.5 10V6.5a3.5 3.5 0 0 1 7 0V10"/></svg>
          <span class="cart-label">سبد خرید</span> <span class="count" id="cartCount">{{ fa_num($cartCount) }}</span>
        </a>
      </div>
    </div>
  </div>
</header>
