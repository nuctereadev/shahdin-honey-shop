@extends('layouts.app')

@section('title', $product->name.' | '.setting('site_name', 'شهدین'))
@section('description', $product->meta ?: setting('default_description'))

@section('content')
<section class="page-sec"><div class="wrap">
  @include('partials.crumbs', ['crumbs' => $crumbs])
  <div class="pdp">
    <div class="pdp-img">
      <img src="{{ asset('images/'.($product->image ?: 'cat-konar.jpg')) }}" alt="{{ $product->name }}">
      @if ($product->discount_percent > 0)<span class="off">{{ fa_num($product->discount_percent) }}٪ تخفیف</span>@endif
    </div>
    <div class="pdp-info">
      @if ($product->category)
        <a class="cat-lat" href="{{ route('category', $product->category) }}">{{ $product->category->name }}</a>
      @endif
      <h1>{{ $product->name }}</h1>
      <p class="pdp-meta">{{ $product->meta }}</p>
      <div class="pdp-price">
        <span class="price">{{ toman($product->price) }}<small> تومان</small></span>
        @if ($product->old_price && $product->old_price > $product->price)
          <span class="old-price">{{ toman($product->old_price) }} تومان</span>
        @endif
      </div>
      <div class="pdp-row">
        <span>دسته‌بندی:</span>
        @if ($product->category)<a href="{{ route('category', $product->category) }}"><b>{{ $product->category->name }}</b></a>@else<span>—</span>@endif
      </div>
      <div class="pdp-row">
        <span>موجودی:</span>
        @if ($product->stock > 0)
          <b class="in-stock">{{ fa_num($product->stock) }} عدد در انبار</b>
        @else
          <b class="out-stock">فعلاً ناموجود</b>
        @endif
      </div>
      <div class="pdp-actions">
        <button class="btn btn-add-lg" type="button" data-add="{{ $product->name }}" data-url="{{ route('cart.add', $product) }}" @disabled($product->stock <= 0)><span>افزودن به سبد خرید</span></button>
        <a class="btn btn-dark" href="{{ route('cart.index') }}">مشاهدهٔ سبد خرید</a>
      </div>
      <div class="pdp-notes">
        <div>✓ عسل خام و طبیعی با ضمانت اصالت و برگهٔ آنالیز</div>
        <div>🚚 ارسال سریع؛ رایگان برای سفارش‌های بالای {{ toman(\App\Support\Cart::freeFrom()) }} تومان</div>
        <div>↺ هفت روز مهلت بازگشت کالا</div>
      </div>
    </div>
  </div>

  <div class="pdp-desc">
    <h2>دربارهٔ این محصول</h2>
    @foreach (preg_split('/\n+/', trim((string) $product->description)) as $para)
      @if (trim($para) !== '')<p>{{ $para }}</p>@endif
    @endforeach
  </div>

  @if (count($related) > 0)
    <div class="related-head">
      <h2>محصولات مشابه</h2>
      <a class="link" href="{{ route('search') }}">همهٔ محصولات ‹</a>
    </div>
    <div class="pgrid">
      @foreach ($related as $item)
        <x-product-card :product="$item" />
      @endforeach
    </div>
  @endif
</div></section>
@endsection
