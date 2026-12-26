<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#ffffff">
<title>@yield('title', setting('site_name').' | '.setting('site_tagline'))</title>
<meta name="description" content="@yield('description', 'فروشگاه آنلاین محصولات اصل آرایشی و مراقبتی ماهورا؛ با ضمانت اصالت و ارسال به سراسر کشور.')">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/site.css') }}">
<link rel="stylesheet" href="{{ asset('css/shop.css') }}">
</head>
<body>

@include('partials.topbar')
@include('partials.header')
@include('partials.nav')

<main>
@yield('content')
</main>

@include('partials.footer')
@include('partials.bottom-nav')
@include('partials.toast')

<script>
window.MAHOORA = {
  slides: @json($heroSlides ?? []),
  cartCount: {{ \App\Support\Cart::count() }},
  freeFrom: {{ \App\Support\Cart::FREE_SHIPPING_FROM }},
  urls: { cart: "{{ route('cart.index') }}", search: "{{ route('search') }}" }
};
</script>
<script src="{{ asset('js/site.js') }}"></script>
</body>
</html>
