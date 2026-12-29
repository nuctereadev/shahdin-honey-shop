@php($cartCount = \App\Support\Cart::count())
<footer id="footer">
  <div class="wrap">
    <div class="news">
      <div><h3>{{ setting('newsletter_title', 'از تخفیف‌ها جا نمانید') }}</h3><p>{{ setting('newsletter_text', 'جشنوارهٔ هر برداشت و عسل‌های تازه را زودتر از همه باخبر شوید.') }}</p></div>
      <form id="newsForm">
        @csrf
        <input type="email" name="email" required placeholder="{{ setting('newsletter_placeholder', 'ایمیل شما') }}" aria-label="ایمیل برای خبرنامه">
        <button type="submit">{{ setting('newsletter_button', 'عضویت') }}</button>
      </form>
      <p class="ok" id="newsOk"><svg class="ic" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="m8.5 12.5 2.5 2.5 4.5-5"/></svg><span id="newsOkText">{{ setting('newsletter_success', 'عضویت شما در خبرنامهٔ شهدین ثبت شد.') }}</span></p>
    </div>

    <div class="fgrid">
      <div class="col">
        <div class="flogo"><span class="hex"><svg class="ic" viewBox="0 0 24 24"><path d="M12 3c3 4.5 6 7.6 6 11a6 6 0 1 1-12 0c0-3.4 3-6.5 6-11Z"/></svg></span>{{ setting('site_name', 'شهدین') }}</div>
        <p>{{ setting('footer_about') }}</p>
        <div class="social">
          <a href="#footer" aria-label="اینستاگرام {{ setting('site_name', 'شهدین') }}"><svg class="ic" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r=".6" fill="currentColor"/></svg></a>
          <a href="#footer" aria-label="تلگرام {{ setting('site_name', 'شهدین') }}"><svg class="ic" viewBox="0 0 24 24"><path d="M21 4 3 11.5l6 2.5 2.5 6L15 16l5 4Z"/><path d="M9 14l9-7"/></svg></a>
          <a href="#footer" aria-label="واتساپ {{ setting('site_name', 'شهدین') }}"><svg class="ic" viewBox="0 0 24 24"><path d="M12 3a9 9 0 0 0-7.8 13.5L3 21l4.6-1.2A9 9 0 1 0 12 3Z"/><path d="M9 9.5c.5 2.5 3 5 5.5 5.5l1-1.5 2.5 1c-.3 1.5-1.5 2.5-3 2.3C10.5 16.3 7.7 13.5 7.2 9c-.2-1.5.8-2.7 2.3-3l1 2.5Z"/></svg></a>
          <a href="#footer" aria-label="آپارات {{ setting('site_name', 'شهدین') }}"><svg class="ic" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="m10 8.5 6 3.5-6 3.5Z"/></svg></a>
        </div>
      </div>
      <div class="col">
        <h4>دسترسی سریع</h4>
        <ul class="links">
          @foreach ($footerQuick as $link)
            <li><a href="{{ nav_url($link->url) }}">{{ $link->title }}</a></li>
          @endforeach
        </ul>
      </div>
      <div class="col">
        <h4>خدمات مشتریان</h4>
        <ul class="links">
          @foreach ($footerService as $link)
            <li><a href="{{ nav_url($link->url) }}">{{ $link->title }}</a></li>
          @endforeach
        </ul>
      </div>
      <div class="col">
        <h4>تماس با {{ setting('site_name', 'شهدین') }}</h4>
        <ul class="contact">
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M12 21s7-5.5 7-11a7 7 0 1 0-14 0c0 5.5 7 11 7 11Z"/><circle cx="12" cy="10" r="2.6"/></svg><span>{{ setting('address') }}</span></li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/></svg><span class="ltr">{{ setting('phone1_display', '054 - 3322 4455') }}</span></li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="7" y="2.5" width="10" height="19" rx="2.5"/><path d="M11 18.5h2"/></svg><span class="ltr">{{ setting('phone2_display', '0915 123 4567') }}</span></li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg><span class="ltr">{{ setting('email', 'info@shahdin.ir') }}</span></li>
        </ul>
      </div>
    </div>

    <div class="copy">
      <span>{{ setting('copyright', '© ۱۴۰۴ فروشگاه عسل شهدین — همهٔ حقوق محفوظ است.') }}</span>
      <span>{{ setting('tagline', 'عسل طبیعی سیستان، از کندو تا سفره') }}</span>
    </div>
  </div>
</footer>

<nav class="bottombar" aria-label="ناوبری موبایل">
  <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'on' : '' }}"><svg class="ic" viewBox="0 0 24 24"><path d="m4 11 8-7 8 7v9a1 1 0 0 1-1 1h-5v-6h-4v6H5a1 1 0 0 1-1-1Z"/></svg>خانه</a>
  <a href="{{ route('home') }}#cats"><svg class="ic" viewBox="0 0 24 24"><rect x="4" y="4" width="7" height="7" rx="2"/><rect x="13" y="4" width="7" height="7" rx="2"/><rect x="4" y="13" width="7" height="7" rx="2"/><rect x="13" y="13" width="7" height="7" rx="2"/></svg>دسته‌بندی</a>
  <a href="{{ route('cart.index') }}" id="bbCart" class="{{ request()->routeIs('cart.*') ? 'on' : '' }}"><svg class="ic" viewBox="0 0 24 24"><path d="M3 4h2l2.4 12.2a1.5 1.5 0 0 0 1.5 1.2h8.9a1.5 1.5 0 0 0 1.5-1.2L21 8H6"/><circle cx="10" cy="21" r="1"/><circle cx="18" cy="21" r="1"/></svg>سبد خرید<span class="badge cartBadge {{ $cartCount > 0 ? 'on' : '' }}">{{ fa_num($cartCount) }}</span></a>
  <a href="{{ nav_url('/#footer') }}"><svg class="ic" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 5-5.5 8-5.5s6.5 1.5 8 5.5"/></svg>حساب من</a>
</nav>

<div class="toast" id="toast"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M20 6 9 17l-5-5"/></svg><span id="toastText"></span></div>
