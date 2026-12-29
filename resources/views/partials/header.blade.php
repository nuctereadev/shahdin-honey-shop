@php($cartCount = \App\Support\Cart::count())
<header>
  <div class="wrap hbar">
    <button class="hbtn burger" id="burger" aria-label="باز کردن منو"><svg class="ic" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h10"/></svg></button>
    <a class="logo" href="{{ route('home') }}" aria-label="{{ setting('site_name', 'شهدین') }}">
      <span class="hex"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3c3 4.5 6 7.6 6 11a6 6 0 1 1-12 0c0-3.4 3-6.5 6-11Z"/></svg></span>
      <span>{{ setting('site_name', 'شهدین') }}<small>{{ setting('site_tagline', 'عسل طبیعی سیستان') }}</small></span>
    </a>
    <nav class="main">
      @foreach ($navLinks as $link)
        <a href="{{ nav_url($link->url) }}">{{ $link->title }}</a>
      @endforeach
    </nav>
    <div class="hicons">
      <button class="hbtn" id="searchBtn" aria-label="جستجو"><svg class="ic" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></button>
      <a class="hbtn acct" href="{{ nav_url('/#footer') }}" aria-label="حساب کاربری"><svg class="ic" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 5-5.5 8-5.5s6.5 1.5 8 5.5"/></svg></a>
      <a class="hbtn" href="{{ route('cart.index') }}" aria-label="سبد خرید"><svg class="ic" viewBox="0 0 24 24"><path d="M3 4h2l2.4 12.2a1.5 1.5 0 0 0 1.5 1.2h8.9a1.5 1.5 0 0 0 1.5-1.2L21 8H6"/><circle cx="10" cy="21" r="1"/><circle cx="18" cy="21" r="1"/></svg><span class="badge cartBadge {{ $cartCount > 0 ? 'on' : '' }}">{{ fa_num($cartCount) }}</span></a>
    </div>
  </div>
  <div class="searchrow" id="searchRow">
    <div class="wrap in">
      <input type="search" id="searchInput" value="{{ request('q') }}" placeholder="{{ setting('search_placeholder', 'جستجوی عسل کنار، چهل گیاه، با موم…') }}" aria-label="جستجوی محصول">
      <button id="searchGo">جستجو</button>
    </div>
  </div>
</header>
