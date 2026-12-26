@php($cartCount = \App\Support\Cart::count())
<nav class="bottom-nav" aria-label="ناوبری اصلی موبایل">
  <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'on' : '' }}" id="bnHome"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 11 9-8 9 8"/><path d="M5.5 9.5V21h13V9.5"/></svg>خانه</a>
  <a href="{{ route('home') }}#categories"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/></svg>دسته‌بندی</a>
  <a href="{{ route('cart.index') }}" class="{{ request()->routeIs('cart.*') ? 'on' : '' }}" id="bnCart" aria-label="سبد خرید"><span class="bn-count" id="bnCartCount">{{ fa_num($cartCount) }}</span><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 8h14l-1.2 12H6.2L5 8Z"/><path d="M8.5 10V6.5a3.5 3.5 0 0 1 7 0V10"/></svg>سبد خرید</a>
  <a href="{{ route('admin.login') }}"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 5-6 8-6s6.5 2 8 6"/></svg>حساب من</a>
</nav>
