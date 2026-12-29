@extends('layouts.app')

@section('title', $title.' | '.setting('site_name', 'شهدین'))

@section('content')
<section class="page-sec"><div class="wrap">
  @include('partials.crumbs', ['crumbs' => $crumbs ?? []])
  <div class="page-head">
    <div>
      <h1 class="page-title">{{ $title }}</h1>
      @if (! empty($subtitle))<p class="page-sub">{{ $subtitle }}</p>@endif
    </div>
    <form class="sortbar" method="GET" action="{{ url()->current() }}">
      @if (! empty($query))<input type="hidden" name="q" value="{{ $query }}">@endif
      <label>مرتب‌سازی:
        <select name="sort" onchange="this.form.submit()">
          <option value="" @selected(! request('sort'))>پیشنهاد شهدین</option>
          <option value="new" @selected(request('sort') === 'new')>جدیدترین</option>
          <option value="cheap" @selected(request('sort') === 'cheap')>ارزان‌ترین</option>
          <option value="expensive" @selected(request('sort') === 'expensive')>گران‌ترین</option>
          <option value="discount" @selected(request('sort') === 'discount')>بیشترین تخفیف</option>
        </select>
      </label>
    </form>
  </div>

  @if (count($products) === 0)
    <div class="empty-box">
      <div class="ic">🍯</div>
      <h3>کالایی با این مشخصات پیدا نشد</h3>
      <p>عبارت دیگری را جست‌وجو کنید یا همهٔ عسل‌های شهدین را ببینید.</p>
      <a class="btn" href="{{ route('search') }}">دیدن همهٔ محصولات</a>
    </div>
  @else
    <div class="pgrid">
      @foreach ($products as $product)
        <x-product-card :product="$product" />
      @endforeach
    </div>
  @endif
</div></section>
@endsection
