(function () {
  "use strict";

  var fa = function (n) { return Number(n).toLocaleString('fa-IR'); };
  var cfg = window.MAHOORA || { slides: [], cartCount: 0 };
  var toastEl = document.getElementById('toast');
  var toastT;
  var token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

  function toast(msg) {
    if (!toastEl) return;
    toastEl.textContent = msg;
    toastEl.classList.add('show');
    clearTimeout(toastT);
    toastT = setTimeout(function () { toastEl.classList.remove('show'); }, 2600);
  }

  function setCount(n) {
    var a = document.getElementById('cartCount');
    var b = document.getElementById('bnCartCount');
    if (a) a.textContent = fa(n);
    if (b) b.textContent = fa(n);
  }

  /* favorites (saved in the browser) */
  var FAV_KEY = 'mahoora_favs';
  function getFavs() {
    try { return JSON.parse(localStorage.getItem(FAV_KEY) || '[]').map(String); } catch (err) { return []; }
  }
  function syncFavs() {
    var list = getFavs();
    document.querySelectorAll('.heart[data-id]').forEach(function (h) {
      var on = list.indexOf(String(h.getAttribute('data-id'))) !== -1;
      h.classList.toggle('on', on);
      h.textContent = on ? '♥' : '♡';
    });
    var badge = document.getElementById('favCount');
    if (badge) { badge.textContent = fa(list.length); badge.hidden = list.length === 0; }
  }
  function toggleFav(heart) {
    var id = heart.getAttribute('data-id');
    if (!id) return;
    var list = getFavs();
    var i = list.indexOf(String(id));
    if (i === -1) { list.push(String(id)); toast('به علاقه‌مندی‌ها اضافه شد'); }
    else { list.splice(i, 1); toast('از علاقه‌مندی‌ها حذف شد'); }
    try { localStorage.setItem(FAV_KEY, JSON.stringify(list)); } catch (err) {}
    syncFavs();
  }
  syncFavs();

  /* toast buttons */
  document.addEventListener('click', function (e) {
    var t = e.target.closest('[data-toast]');
    if (t) { toast(t.getAttribute('data-toast')); return; }

    var heart = e.target.closest('.heart');
    if (heart) { toggleFav(heart); return; }

    var favBtn = e.target.closest('#favBtn');
    if (favBtn) {
      var c = getFavs().length;
      toast(c ? fa(c) + ' کالا در علاقه‌مندی‌های شماست' : 'هنوز کالایی را به علاقه‌مندی‌ها اضافه نکرده‌اید');
      return;
    }

    var step = e.target.closest('.qstep');
    if (step) {
      var box = step.closest('.qty-pick');
      var input = box ? box.querySelector('input') : null;
      if (input) {
        var max = parseInt(input.getAttribute('max'), 10) || 99;
        input.value = Math.min(max, Math.max(1, (parseInt(input.value, 10) || 1) + parseInt(step.getAttribute('data-step'), 10)));
      }
    }
  });

  /* add to cart */
  document.addEventListener('click', function (e) {
    var add = e.target.closest('.add-btn');
    if (!add) return;
    e.preventDefault();
    add.disabled = true;

    var qtySource = add.getAttribute('data-qty');
    var qtyInput = qtySource ? document.getElementById(qtySource) : null;
    var qty = qtyInput ? Math.max(1, parseInt(qtyInput.value, 10) || 1) : 1;

    fetch(add.getAttribute('data-url'), {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': token
      },
      body: JSON.stringify({ qty: qty })
    }).then(function (res) {
      return res.json().then(function (data) { return { ok: res.ok, data: data }; });
    }).then(function (r) {
      if (!r.ok) { toast('افزودن به سبد انجام نشد.'); return; }
      setCount(r.data.count);
      add.classList.add('added');
      toast(r.data.message || 'به سبد خرید اضافه شد');
    }).catch(function () {
      toast('ارتباط برقرار نشد. صفحه را دوباره باز کنید.');
    }).then(function () {
      add.disabled = false;
    });
  });

  /* filter tabs */
  document.querySelectorAll('[data-tabs]').forEach(function (tabs) {
    var grid = document.getElementById(tabs.getAttribute('data-tabs'));
    if (!grid) return;
    tabs.addEventListener('click', function (e) {
      var btn = e.target.closest('button');
      if (!btn) return;
      tabs.querySelectorAll('button').forEach(function (b) { b.classList.remove('on'); });
      btn.classList.add('on');
      var f = btn.getAttribute('data-f');
      var shown = 0;
      grid.querySelectorAll('[data-cat]').forEach(function (card) {
        var ok = f === 'all' || card.getAttribute('data-cat') === f;
        card.style.display = ok ? '' : 'none';
        if (ok) shown++;
      });
      if (!shown) toast('در این دسته فعلاً محصولی نیست');
    });
  });

  /* magazine tabs: active state only */
  document.querySelectorAll('.tabs:not([data-tabs])').forEach(function (tabs) {
    tabs.addEventListener('click', function (e) {
      var b = e.target.closest('button');
      if (!b) return;
      tabs.querySelectorAll('button').forEach(function (x) { x.classList.remove('on'); });
      b.classList.add('on');
    });
  });

  /* search */
  var searchForm = document.getElementById('searchForm');
  if (searchForm) {
    searchForm.addEventListener('submit', function (e) {
      var q = document.getElementById('searchInput').value.trim();
      if (!q) { e.preventDefault(); toast('نام محصول یا برند را وارد کنید'); }
    });
  }

  /* newsletter */
  var newsForm = document.getElementById('newsForm');
  if (newsForm) {
    newsForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var email = document.getElementById('newsEmail').value.trim();
      if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email)) { toast('ایمیل معتبر وارد کنید'); return; }

      fetch(newsForm.getAttribute('action'), {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
        body: JSON.stringify({ email: email })
      }).then(function (res) {
        return res.json().then(function (data) { return { ok: res.ok, data: data }; });
      }).then(function (r) {
        toast(r.ok ? r.data.message : 'ایمیل معتبر وارد کنید');
        if (r.ok) newsForm.reset();
      }).catch(function () { toast('ثبت نشد. دوباره تلاش کنید.'); });
    });
  }

  /* to top */
  var toTop = document.getElementById('toTop');
  if (toTop) toTop.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });

  /* hero slider */
  var slides = cfg.slides || [];
  var titleEl = document.getElementById('heroTitle');
  var textEl = document.getElementById('heroText');
  var dots = document.querySelectorAll('#heroDots button');
  var cur = 0;

  function goSlide(i) {
    if (!slides.length || !titleEl) return;
    cur = (i + slides.length) % slides.length;
    titleEl.innerHTML = slides[cur].title;
    textEl.textContent = slides[cur].text || '';
    dots.forEach(function (d, j) { d.classList.toggle('on', j === cur); });
  }

  dots.forEach(function (d, i) { d.addEventListener('click', function () { goSlide(i); }); });
  document.querySelectorAll('[data-slide]').forEach(function (b) {
    b.addEventListener('click', function () {
      goSlide(cur + (b.getAttribute('data-slide') === 'next' ? 1 : -1));
    });
  });
  if (slides.length > 1 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    setInterval(function () { if (!document.hidden) goSlide(cur + 1); }, 6000);
  }

  var heroEl = document.querySelector('.hero');
  if (heroEl) {
    var touchX = null;
    heroEl.addEventListener('touchstart', function (e) { touchX = e.touches[0].clientX; }, { passive: true });
    heroEl.addEventListener('touchend', function (e) {
      if (touchX === null) return;
      var dx = e.changedTouches[0].clientX - touchX;
      touchX = null;
      if (Math.abs(dx) > 45) goSlide(cur + (dx > 0 ? -1 : 1));
    }, { passive: true });
  }

  /* countdown to end of month */
  function tick() {
    var now = new Date();
    var end = new Date(now.getFullYear(), now.getMonth() + 1, 1);
    var diff = Math.max(0, end - now);
    var s = Math.floor(diff / 1000);
    var vals = { d: Math.floor(s / 86400), h: Math.floor(s / 3600) % 24, m: Math.floor(s / 60) % 60, s: s % 60 };
    document.querySelectorAll('[data-cd]').forEach(function (el) {
      el.textContent = fa(String(vals[el.getAttribute('data-cd')]).padStart(2, '0'));
    });
  }
  if (document.querySelector('[data-cd]')) { tick(); setInterval(tick, 1000); }
})();
