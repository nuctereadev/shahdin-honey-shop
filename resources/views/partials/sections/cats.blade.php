<section class="wrap" id="cats">
  <div class="band">
    <div class="wrap">
      <h2 class="sec-title">{{ setting('cats_title', 'دسته‌بندی محصولات') }}</h2>
      <p class="sec-sub">{{ setting('cats_sub') }}</p>
      <div class="slider" data-slider>
        <div class="track">
          @foreach ($categories as $category)
            <a class="cat" href="{{ route('category', $category) }}"><span class="ph"><img src="{{ asset('images/'.($category->image ?: 'cat-konar.jpg')) }}" alt="{{ $category->name }}"></span><h3>{{ $category->name }}</h3><span>{{ fa_num($category->products_count) }} محصول</span></a>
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
