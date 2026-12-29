<section class="features wrap">
  <div class="grid">
    @foreach ($features as $feature)
      <div class="feat"><span class="hex">
        @switch($feature->icon)
          @case('shield')<svg class="ic" viewBox="0 0 24 24"><path d="M12 3l7 3v5c0 5-3 8.5-7 10-4-1.5-7-5-7-10V6Z"/><path d="m9 12 2 2 4-4"/></svg>@break
          @case('card')<svg class="ic" viewBox="0 0 24 24"><rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10h18M7 15h4"/></svg>@break
          @case('head')<svg class="ic" viewBox="0 0 24 24"><path d="M4 13a8 8 0 0 1 16 0"/><rect x="3" y="13" width="4" height="6" rx="2"/><rect x="17" y="13" width="4" height="6" rx="2"/><path d="M19 19a4 4 0 0 1-4 2h-2"/></svg>@break
          @default<svg class="ic" viewBox="0 0 24 24"><path d="M3 7h11v9H3zM14 10h4l3 3v3h-7z"/><circle cx="7" cy="18" r="1.8"/><circle cx="17" cy="18" r="1.8"/></svg>
        @endswitch
      </span><span><b>{{ $feature->title }}</b><span>{{ $feature->subtitle }}</span></span></div>
    @endforeach
  </div>
</section>
