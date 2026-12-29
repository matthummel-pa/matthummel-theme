{{-- Home featured project card. Expects $p work/project card array. --}}
@php
  $title = (string) ($p['title'] ?? '');
  $url = esc_url($p['url'] ?? \App\mh_work_listing_url());
  $image = (string) ($p['image'] ?? '');
  $blurb = trim((string) ($p['blurb'] ?? $p['summary'] ?? ''));
@endphp
<article class="h-project-card">
  <a class="h-project-card__media" href="{{ $url }}" tabindex="-1" aria-hidden="true">
    @if ($image !== '')
      {{-- The link is hidden from assistive tech (the title link follows); the alt is for image search. --}}
      <img
        src="{{ esc_url($image) }}"
        alt="{{ sprintf(__('%s demo screenshot', 'sage'), $title) }}"
        width="640"
        height="400"
        loading="lazy"
        decoding="async"
      >
    @else
      <span class="h-project-card__fallback">{{ $title }}</span>
    @endif
  </a>
  <div class="h-project-card__body">
    @include('partials.project-type-row', ['p' => $p, 'oneTag' => true])
    <h3 class="h-project-card__title">
      <a href="{{ $url }}">{{ $title }}</a>
    </h3>
    @if ($blurb !== '')
      <p class="h-project-card__blurb">{{ wp_trim_words($blurb, 28, '…') }}</p>
    @endif
    <p class="h-project-card__links">
      <a class="shop-link shop-link--forward" href="{{ $url }}">{{ __('Open project', 'sage') }}<span class="visually-hidden"> {{ $title }}</span> <span class="shop-link__icon" aria-hidden="true">&rarr;</span></a>
    </p>
  </div>
</article>
