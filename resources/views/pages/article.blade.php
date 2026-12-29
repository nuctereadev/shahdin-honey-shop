@extends('layouts.app')

@section('title', $article->title.' | وبلاگ '.setting('site_name', 'شهدین'))
@section('description', $article->excerpt ?: setting('default_description'))

@section('content')
<section class="page-sec"><div class="wrap">
  @include('partials.crumbs', ['crumbs' => $crumbs])
  <article class="article-page">
    <span class="meta"><span class="chip">{{ $article->tag }}</span> ◷ {{ $article->read_time }}</span>
    <h1>{{ $article->title }}</h1>
    <div class="article-meta">@if ($article->date_label)<span>{{ $article->date_label }}</span>@endif</div>
    @if ($article->image)
      <img class="article-cover" src="{{ asset('images/'.$article->image) }}" alt="{{ $article->title }}">
    @endif
    @if ($article->excerpt)<p class="article-lead">{{ $article->excerpt }}</p>@endif
    <div class="article-body">
      @foreach (preg_split('/\n+/', trim((string) $article->body)) as $para)
        @if (trim($para) !== '')<p>{{ $para }}</p>@endif
      @endforeach
    </div>
  </article>

  @if (count($more) > 0)
    <div class="article-more">
      <div class="related-head">
        <h2>مقاله‌های دیگر</h2>
        <a class="link" href="{{ route('magazine') }}">همهٔ مقاله‌ها ‹</a>
      </div>
      <div class="mag-grid">
        @foreach ($more as $item)
          <article class="mag-card">
            @if ($item->image)
              <a href="{{ route('article', $item) }}"><img loading="lazy" src="{{ asset('images/'.$item->image) }}" alt="{{ $item->title }}"></a>
            @endif
            <span class="meta"><span class="chip">{{ $item->tag }}</span> ◷ {{ $item->read_time }}</span>
            <h3><a href="{{ route('article', $item) }}">{{ $item->title }}</a></h3>
            <p>{{ $item->excerpt }}</p>
            <a class="btn" href="{{ route('article', $item) }}">ادامه مطلب</a>
          </article>
        @endforeach
      </div>
    </div>
  @endif
</div></section>
@endsection
