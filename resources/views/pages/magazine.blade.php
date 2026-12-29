@extends('layouts.app')

@section('title', ($title ?? 'مجلهٔ عسل شهدین').' | '.setting('site_name', 'شهدین'))

@section('content')
<section class="page-sec"><div class="wrap">
  @include('partials.crumbs', ['crumbs' => $crumbs])
  <h1 class="page-title">{{ $title ?? 'مجلهٔ عسل شهدین' }}</h1>
  @if (! empty($subtitle))<p class="page-sub">{{ $subtitle }}</p>@endif
  <div class="mag-grid">
    @foreach ($articles as $article)
      <article class="mag-card">
        @if ($article->image)
          <a href="{{ route('article', $article) }}"><img loading="lazy" src="{{ asset('images/'.$article->image) }}" alt="{{ $article->title }}"></a>
        @endif
        <span class="meta"><span class="chip">{{ $article->tag }}</span> ◷ {{ $article->read_time }}</span>
        <h3><a href="{{ route('article', $article) }}">{{ $article->title }}</a></h3>
        <p>{{ $article->excerpt }}</p>
        <a class="btn" href="{{ route('article', $article) }}">ادامه مطلب</a>
      </article>
    @endforeach
  </div>
</div></section>
@endsection
