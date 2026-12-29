<section class="about wrap" id="about">
  <div class="grid">
    <div>
      <span class="kicker"><svg class="ic" style="width:17px;height:17px" viewBox="0 0 24 24"><path d="M12 3c3 4.5 6 7.6 6 11a6 6 0 1 1-12 0c0-3.4 3-6.5 6-11Z"/></svg>{{ setting('about_kicker', 'خرید عسل طبیعی و ارگانیک') }}</span>
      <h2>{{ setting('about_title', 'محصولی از دل سیستان') }}</h2>
      <h3>{{ setting('about_h', 'از کندوی زنبورستان، بدون واسطه تا خانهٔ شما') }}</h3>
      <p>{{ setting('about_text') }}</p>
      <ul class="feats">
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M20 6 9 17l-5-5"/></svg>{{ setting('about_feat1', 'ضمانت اصالت و بازگشت') }}</li>
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M20 6 9 17l-5-5"/></svg>{{ setting('about_feat2', 'عسل خام، بدون افزودنی') }}</li>
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M20 6 9 17l-5-5"/></svg>{{ setting('about_feat3', 'بسته‌بندی بهداشتی و محکم') }}</li>
      </ul>
      <a class="btn" href="#deals">{{ setting('about_cta', 'مشاهده محصولات') }}
        <svg class="ic" viewBox="0 0 24 24"><path d="M19 12H5m0 0 6-6m-6 6 6 6"/></svg></a>
    </div>
    <div class="pic">
      <div class="frame"><img src="{{ asset('images/about-honey.jpg') }}" alt="{{ setting('about_img_alt', 'ظرف عسل طبیعی شهدین روی میز چوبی') }}"></div>
      <div class="stamp">
        <span class="hex"><svg class="ic" viewBox="0 0 24 24"><path d="M12 3l7 3v5c0 5-3 8.5-7 10-4-1.5-7-5-7-10V6Z"/><path d="m9 12 2 2 4-4"/></svg></span>
        <span><b>{{ setting('stamp_title', 'آزمایش‌شده و دارای برگهٔ آنالیز') }}</b><span>{{ setting('stamp_text', 'ساکارز زیر ۳ درصد در عسل کنار') }}</span></span>
      </div>
    </div>
  </div>
</section>
