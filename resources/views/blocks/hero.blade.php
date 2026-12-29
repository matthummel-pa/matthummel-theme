{{-- matthummel/hero: wraps the heading, intro and buttons in the shared page hero. --}}
@php
  $eyebrow = trim((string) ($attributes['eyebrow'] ?? ''));
  // On About the photo moves out of the hero into the Story section's right
  // column (blocks/section, 3.7.34); the toggle and caption still live here.
  $showPortrait = ! empty($attributes['showPortrait']) && \App\mh_profile_photo_url(640) !== '' && ! is_page('about');
  $caption = trim((string) ($attributes['portraitCaption'] ?? ''));
@endphp
@if (($attributes['layout'] ?? 'page') === 'home')
  {{-- Home: the full-height photo hero. Size, alignment and accent come from Customize → Home hero. --}}
  @php
    $hero = \App\mh_home_hero();
    // Code collage (3.8.1): tilted code cards instead of the photo, copy centred.
    $isCollage = ($attributes['background'] ?? 'photo') === 'collage';
    // Featured theme (3.21.0): a calm gradient and one theme card beside the copy.
    $isFeatured = ($attributes['background'] ?? 'photo') === 'featured';
    // Desk drawing (3.65.0): the same calm gradient with an animated line drawing instead of a product card.
    $isDesk = ($attributes['background'] ?? 'photo') === 'desk';
    $shot = $isDesk
        ? collect(\App\mh_home_featured_projects(4))->reverse()->first(fn ($p) => ($p['image'] ?? '') !== '' && ($p['url'] ?? '') !== '')
        : null;
    $heroImage = ($isCollage || $isFeatured || $isDesk) ? '' : \App\mh_hero_background_url();
  @endphp
  <section class="h-hero h-hero--photo h-hero--viewport{{ $hero['accent'] ? ' h-hero--accent' : '' }} h-hero--{{ $isCollage ? 'center' : $hero['align'] }} h-hero--pad-{{ $hero['pad'] }}{{ $isCollage ? ' h-hero--collage' : '' }}{{ $isFeatured ? ' h-hero--feat' : '' }}{{ $isDesk ? ' h-hero--desk' : '' }} mh-block-hero">
    @if ($isCollage)
      @include('partials.hero-collage')
    @elseif ($isFeatured || $isDesk)
      <div class="h-hero__media h-hero__calm" aria-hidden="true"></div>
    {{-- 3.68.0: heroes are light, so the photo background layer is no longer printed (it was hidden but still downloaded at high priority). --}}
    @endif
    <div class="container wide h-hero__inner">
      <div class="h-hero__panel">
        <div class="h-hero__copy">
          @if ($eyebrow !== '')
            <p class="h-hero__kicker">{{ $eyebrow }}</p>
          @endif
          {!! $content !!}
        </div>
      </div>
      @if ($isFeatured)
        @include('partials.hero-featured')
      @elseif ($isDesk)
        {{-- Design A: a screenshot of real work where the line drawing was. The drawing is the fallback. --}}
        @if ($shot !== null)
          <a class="h-hero__shot" href="{{ esc_url($shot['url']) }}">
            <img src="{{ esc_url($shot['image']) }}" alt="{{ sprintf(__('%s demo screenshot', 'sage'), $shot['title']) }}" width="640" height="400" fetchpriority="high" decoding="async">
            <span class="h-hero__shot-label">{{ $shot['title'] }} <span aria-hidden="true">&rarr;</span></span>
          </a>
        @else
          @include('partials.hero-stack')
        @endif
      @endif
    </div>
    @include('partials.hero-wave')
  </section>
  <ul class="h-proof">
    <li><strong>{{ __('Since 2011', 'sage') }}</strong> {{ __('building websites', 'sage') }}</li>
    <li><strong>{{ __('Live demos', 'sage') }}</strong> {{ __('for every theme and plugin', 'sage') }}</li>
    <li><strong>{{ __('One business day', 'sage') }}</strong> {{ __('to reply', 'sage') }}</li>
  </ul>
@else
@component('partials.page-hero', ['useScene' => in_array($attributes['background'] ?? 'photo', ['scene', 'collage'], true), 'extra' => trim('mh-block-hero '.($showPortrait ? 'about-hero ' : '').($attributes['className'] ?? ''))])
  @if ($showPortrait)
    <div class="about-hero__grid">
      <div class="about-hero__copy">
        @if ($eyebrow !== '')
          <p class="eyebrow">{{ $eyebrow }}</p>
        @endif
        {!! $content !!}
      </div>
      @include('partials.about-portrait', ['caption' => $caption, 'eager' => true])
    </div>
  @else
    @if ($eyebrow !== '')
      <p class="eyebrow">{{ $eyebrow }}</p>
    @endif
    {!! $content !!}
  @endif
@endcomponent
@endif
