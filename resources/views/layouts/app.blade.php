<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="color-scheme" content="light">
<meta name="theme-color" content="#f59e0b">
<title>@yield('title', setting('site_title', 'شهدین | فروشگاه عسل طبیعی'))</title>
<meta name="description" content="@yield('description', setting('default_description'))">
<link rel="icon" href="data:,">
<link rel="preconnect" href="https://cdn.jsdelivr.net">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css">
<link rel="stylesheet" href="{{ asset('css/site.css') }}">
<link rel="stylesheet" href="{{ asset('css/shop.css') }}">
</head>
<body>
@include('partials.header')
@include('partials.drawer')
<main id="top">
@yield('content')
</main>
@include('partials.footer')
<script>
window.SHAHDIN = {
  cartCount: {{ \App\Support\Cart::count() }},
  homeUrl: @json(route('home')),
  searchUrl: @json(route('search')),
  newsletterUrl: @json(route('newsletter')),
  newsletterSuccess: @json(setting('newsletter_success', 'عضویت شما در خبرنامهٔ شهدین ثبت شد.'))
};
</script>
<script src="{{ asset('js/site.js') }}"></script>
@stack('scripts')
</body>
</html>
