@php
  $tag = $tag ?? 'header';
  $extra = trim((string) ($extra ?? ''));
  $inner = trim((string) ($innerClass ?? ''));
  $fallback = trim((string) ($image ?? ''));
  $useScene = ! empty($useScene);
  $heroImage = $useScene
    ? \App\mh_hero_scene_url((int) get_the_ID())
    : \App\mh_hero_background_url(null, $fallback);
  if ($heroImage === '' && $fallback !== '') {
    $heroImage = $fallback;
  }
  $heroAlt = trim((string) ($imageAlt ?? ''));
  $viewport = ! empty($viewport);
  // Calm gradient instead of a photo: the same look as the Home hero (3.58.0).
  $calm = ! empty($calm);
@endphp
<{{ $tag }} class="page-header page-header--photo{{ $viewport ? ' page-header--viewport' : '' }}{{ $extra !== '' ? ' '.$extra : '' }}">
  @if ($calm)
    <div class="page-header__media page-header__calm" aria-hidden="true"></div>
  {{-- 3.68.0: heroes are light, so the photo layer is no longer printed. It was hidden by CSS but the image still downloaded on every page. --}}
  @endif
  <div class="container wide page-header-inner{{ $inner !== '' ? ' '.$inner : '' }}">
    <div class="page-header__panel">
      {{-- Breadcrumb on top-level and child pages; the shop prints its own. --}}
      @if (is_page() && ! is_front_page() && ! str_contains($extra, 'shop-hero'))
        <nav class="page-crumbs" aria-label="{{ __('Breadcrumb', 'sage') }}">
          <a href="{{ esc_url(home_url('/')) }}">{{ __('Home', 'sage') }}</a>
          <span aria-hidden="true">/</span>
          <span aria-current="page">{{ html_entity_decode(get_the_title(), ENT_QUOTES | ENT_HTML5, 'UTF-8') }}</span>
        </nav>
      @endif
      {{ $slot }}
      @if (is_page() && ! is_front_page() && ! str_contains($extra, 'shop-hero'))
        <dl class="sw-meta">
          <div><dt>{{ __('Based in', 'sage') }}</dt><dd>{{ __('Gettysburg, PA', 'sage') }}</dd></div>
          <div><dt>{{ __('Updated', 'sage') }}</dt><dd><time datetime="{{ get_the_modified_date('Y-m-d') }}">{{ get_the_modified_date('M Y') }}</time></dd></div>
          <div><dt>{{ __('Status', 'sage') }}</dt><dd class="sw-dot">{{ __('Available for projects', 'sage') }}</dd></div>
        </dl>
      @endif
    </div>
    {{-- Optional framed preview beside the copy (desktop only). Pass it as @slot('aside'). --}}
    @if (! empty($aside))
      <div class="page-header__aside">{{ $aside }}</div>
    @endif
  </div>
  @include('partials.hero-wave')
</{{ $tag }}>
