<div class="drawer" id="drawer" aria-hidden="true">
  <div class="scrim" id="scrim"></div>
  <div class="panel">
    <div class="dhead">
      <span class="dlogo"><span class="hex"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3c3 4.5 6 7.6 6 11a6 6 0 1 1-12 0c0-3.4 3-6.5 6-11Z"/></svg></span>{{ setting('site_name', 'شهدین') }}</span>
      <button class="x" id="drawerX" aria-label="بستن منو"><svg class="ic" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
    </div>
    @foreach ($drawerLinks as $link)
      <a href="{{ nav_url($link->url) }}">{{ $link->title }} <svg class="ic" viewBox="0 0 24 24"><path d="m14 6-6 6 6 6"/></svg></a>
    @endforeach
    <a class="dcall" href="tel:{{ setting('phone2_link', '+989151234567') }}"><svg class="ic" viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/></svg><span>پشتیبانی {{ setting('site_name', 'شهدین') }}</span><span class="ltr">{{ setting('phone2_display', '0915 123 4567') }}</span></a>
  </div>
</div>
