@props(['product'])
<article class="prod">
  <div class="ph"><a href="{{ route('product', $product) }}"><img src="{{ asset('images/'.($product->image ?: 'cat-konar.jpg')) }}" alt="{{ $product->name }}"></a>@if ($product->discount_percent > 0)<span class="off">{{ fa_num($product->discount_percent) }}٪ تخفیف</span>@endif</div>
  <h3><a href="{{ route('product', $product) }}">{{ $product->name }}</a></h3>
  @if ($product->meta)<p class="meta">{{ $product->meta }}</p>@endif
  <div class="price">@if ($product->old_price && $product->old_price > $product->price)<del>{{ toman($product->old_price) }}</del>@endif<b>{{ toman($product->price) }}</b><small>تومان</small></div>
  <div class="add"><button type="button" data-add="{{ $product->name }}" data-url="{{ route('cart.add', $product) }}" @disabled($product->stock <= 0)><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 4h2l2.4 12.2a1.5 1.5 0 0 0 1.5 1.2h8.9a1.5 1.5 0 0 0 1.5-1.2L21 8H6"/><circle cx="10" cy="21" r="1"/><circle cx="18" cy="21" r="1"/></svg><span>{{ $product->stock > 0 ? 'افزودن به سبد خرید' : 'ناموجود' }}</span></button></div>
</article>
