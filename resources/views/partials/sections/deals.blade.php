<section class="deals wrap" id="deals">
  <div class="panel">
    <div class="layout">
      <aside class="side">
        <h2>{!! nl2br(e(setting('deals_title', "محصولات\nتخفیف‌دار"))) !!}</h2>
        <p>{{ setting('deals_note', 'تا پایان جشنوارهٔ برداشت پاییزه') }}</p>
        <div class="count" aria-label="شمارش معکوس پایان تخفیف">
          <div class="cell"><b id="cdD">۰</b><span>روز</span></div>
          <div class="cell"><b id="cdH">۰</b><span>ساعت</span></div>
          <div class="cell"><b id="cdM">۰</b><span>دقیقه</span></div>
          <div class="cell"><b id="cdS">۰</b><span>ثانیه</span></div>
        </div>
        <div class="snav">
          <button class="arrow" data-deal-prev aria-label="محصول قبلی"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="m9 5 7 7-7 7"/></svg></button>
          <button class="arrow" data-deal-next aria-label="محصول بعدی"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="m15 5-7 7 7 7"/></svg></button>
        </div>
      </aside>

      <div class="slider" data-slider id="dealSlider">
        <div class="track">
          @foreach ($deals as $product)
            <x-product-card :product="$product" />
          @endforeach
        </div>
        <div class="snav">
          <button class="arrow prev" aria-label="قبلی"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="m9 5 7 7-7 7"/></svg></button>
          <div class="dots"></div>
          <span class="counter"></span>
          <button class="arrow next" aria-label="بعدی"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="m15 5-7 7 7 7"/></svg></button>
        </div>
      </div>
    </div>
  </div>
</section>
