<footer>
  <svg class="foot-wave" viewBox="0 0 1440 56" preserveAspectRatio="none" aria-hidden="true">
    <path d="M0,0 L560,0 C650,0 680,44 720,44 C760,44 790,0 880,0 L1440,0 L1440,56 L0,56 Z" fill="#fff" transform="translate(0,-2)"/>
  </svg>
  <span class="foot-moon">☾</span>
  <div class="wrap">
    <div class="foot-grid">
      <div class="foot-about-col">
        <a class="logo" href="{{ route('home') }}"><span class="moon">☾</span>
          <span><span class="name">{{ setting('site_name') }}</span><small>{{ setting('site_tagline') }}</small></span></a>
        <p class="foot-about">{{ setting('footer_about') }}</p>
        <ul class="contact">
          <li><span class="ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/></svg></span><span><small>پشتیبانی</small><b dir="ltr">{{ setting('phone') }}</b></span></li>
          <li><span class="ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span><span><small>ایمیل</small><b dir="ltr">{{ setting('email') }}</b></span></li>
          <li><span class="ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-7-5.5-7-11a7 7 0 0 1 14 0c0 5.5-7 11-7 11Z"/><circle cx="12" cy="10" r="2.6"/></svg></span><span><small>نشانی</small><b>{{ setting('address') }}</b></span></li>
        </ul>
      </div>
      <div><h4>دسته‌بندی‌ها</h4><ul class="foot-links">
        @foreach (\App\Models\Category::active()->take(5)->get() as $cat)
          <li><a href="{{ route('category', $cat) }}">{{ $cat->name }}</a></li>
        @endforeach
      </ul></div>
      <div><h4>خدمات مشتریان</h4><ul class="foot-links">
        <li><a href="{{ route('cart.index') }}">پیگیری سفارش</a></li><li><a href="{{ route('search') }}">راهنمای خرید</a></li>
        <li><a href="{{ route('home') }}#footer">ارسال و مرجوعی</a></li><li><a href="{{ route('home') }}#magazine">پرسش‌های متداول</a></li>
        <li><a href="{{ route('home') }}#footer">حریم خصوصی</a></li></ul></div>
      <div><h4>ماهورا</h4><ul class="foot-links">
        <li><a href="{{ route('home') }}#footer">درباره ماهورا</a></li><li><a href="{{ route('home') }}#footer">تماس با ما</a></li>
        <li><a href="{{ route('home') }}#magazine">مجله زیبایی</a></li><li><a href="{{ route('home') }}#brands">برندها</a></li></ul></div>
      <div class="news">
        <h3>{{ setting('newsletter_title') }}</h3>
        <p>{{ setting('newsletter_text') }}</p>
        <form id="newsForm" action="{{ route('newsletter.store') }}" method="POST">@csrf
          <input type="email" id="newsEmail" name="email" placeholder="ایمیل خود را وارد کنید" aria-label="ایمیل">
          <button type="submit">عضویت ←</button></form>
        <div class="social"><span>ما را دنبال کنید</span>
          <a href="#" aria-label="اینستاگرام"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r=".8" fill="currentColor"/></svg></a><a href="#" aria-label="تلگرام"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 3 10 14M21 3l-7 18-4-7-7-4 18-7Z"/></svg></a><a href="#" aria-label="واتساپ"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a9 9 0 1 1-16.6 4.6L3 21l4.5-1.3A9 9 0 0 1 21 12Z"/><path d="M9 9.5c.5 2.5 3 5 5.5 5.5l1-1.5 2.5 1c-.3 1.5-1.3 2.5-3 2.3C10.5 16.3 7.7 13.5 7.2 9c-.2-1.7.8-2.7 2.3-3l1 2.5L9 9.5Z"/></svg></a></div>
      </div>
    </div>
    <div class="trust">
      <div class="item"><span class="ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3l7 3v5c0 5-3.2 8.4-7 10-3.8-1.6-7-5-7-10V6l7-3Z"/><path d="m9 12 2 2 4-4"/></svg></span><span><b>ضمانت اصالت کالا</b><small>تأمین از منابع معتبر</small></span></div>
      <div class="item"><span class="ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 6h12v11H2zM14 10h4l3 3v4h-7"/><circle cx="6.5" cy="17.5" r="1.8"/><circle cx="17" cy="17.5" r="1.8"/></svg></span><span><b>ارسال به سراسر کشور</b><small>بسته‌بندی ایمن</small></span></div>
      <div class="item"><span class="ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2.5" y="5" width="19" height="14" rx="2.5"/><path d="M2.5 10h19"/></svg></span><span><b>پرداخت امن</b><small>درگاه بانکی معتبر</small></span></div>
      <div class="item"><span class="ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 13a8 8 0 0 1 16 0"/><rect x="3" y="13" width="4" height="6" rx="2"/><rect x="17" y="13" width="4" height="6" rx="2"/><path d="M19 19a3 3 0 0 1-3 2h-2"/></svg></span><span><b>پشتیبانی</b><small>پاسخ‌گویی در ساعات کاری</small></span></div>
      <div class="badges"><div>نماد<br>اعتماد</div><div>درگاه<br>پرداخت</div></div>
    </div>
    <div class="foot-bottom">
      <span>{{ setting('copyright') }}</span>
      <button class="to-top" id="toTop"><span>↑</span>بازگشت به بالا</button>
    </div>
  </div>
</footer>
