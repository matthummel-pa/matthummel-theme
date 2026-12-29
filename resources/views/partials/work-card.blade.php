@php
  $shot = ! empty($p['image'])
    ? (string) $p['image']
    : \App\mh_studio_project_image_url($p);
  if ($shot === '' && ! empty($p['post_id'])) {
    $shot = \App\mh_project_card_image_url((int) $p['post_id']);
  }
  $slug = (string) ($p['slug'] ?? '');
  $title = (string) ($p['title'] ?? '');
  $conceptUrl = (string) ($p['url'] ?? \App\mh_concept_page_url($slug, isset($p['post_id']) ? (int) $p['post_id'] : null));
  $featured = ! empty($featured);
  $haystack = strtolower(trim(implode(' ', array_filter([
    $title,
    $p['cat'] ?? '',
    $p['place'] ?? '',
    $p['blurb'] ?? '',
    implode(' ', $p['tech'] ?? []),
    $p['product_type'] ?? '',
  ]))));
  $techKey = '|'.implode('|', array_map(static fn ($t) => strtolower(trim((string) $t)), (array) ($p['tech'] ?? []))).'|';
  $publishedTs = ! empty($p['published']) ? strtotime((string) $p['published']) : false;
@endphp
<article
  class="work-card{{ $featured ? ' work-card--featured' : '' }}"
  id="{{ esc_attr($slug) }}"
  data-work-card
  data-cat="{{ esc_attr((string) ($p['cat'] ?? '')) }}"
  data-search="{{ esc_attr($haystack) }}"
  data-tech="{{ esc_attr($techKey) }}"
  data-title="{{ esc_attr(strtolower($title)) }}"
  data-date="{{ esc_attr($publishedTs ? gmdate('c', $publishedTs) : '') }}"
  data-order="{{ (int) ($order ?? 0) }}"
  @if (! empty($isHidden)) hidden @endif
>
  @if ($shot !== '')
    {{-- The link is hidden from assistive tech (the title link follows); the alt is for image search. --}}
    <a class="work-shot" href="{{ esc_url($conceptUrl) }}" data-fig="{{ trim($title.($publishedTs ? ' / '.gmdate('Y', $publishedTs) : '')) }}" aria-hidden="true" tabindex="-1">
      <img
        src="{{ esc_url($shot) }}"
        alt="{{ sprintf(__('%s demo screenshot', 'sage'), $title) }}"
        width="960"
        height="540"
        loading="{{ $featured ? 'eager' : 'lazy' }}"
        decoding="async"
        @if ($featured)
          fetchpriority="high"
          class="skip-lazy"
          data-no-lazy="1"
        @endif
      >
    </a>
  @endif
  <div class="work-body">
    @if ($featured)
      <p class="eyebrow">{{ __('Featured', 'sage') }}</p>
    @endif
    @include('partials.project-type-row', ['p' => $p, 'oneTag' => true])
    {{-- H3: cards always sit under a section H2 (project browser, More projects). --}}
    <h3><a href="{{ esc_url($conceptUrl) }}">{{ $title }}</a></h3>
    @if ($publishedTs)
      {{-- The year in the figure caption sits inside a link hidden from assistive tech. --}}
      <p class="visually-hidden">{{ sprintf(__('Published %s', 'sage'), gmdate('Y', $publishedTs)) }}</p>
    @endif
    <p class="work-blurb">{{ $p['blurb'] }}</p>
    @if (! empty($detailed) && ! empty($p['tech']))
      <dl class="work-facts">
        <div>
          <dt>{{ __('Built with', 'sage') }}</dt>
          <dd>{{ implode(', ', array_map('strval', (array) $p['tech'])) }}</dd>
        </div>
      </dl>
    @endif
    <div class="work-actions">
      <a class="shop-link shop-link--forward" href="{{ esc_url($conceptUrl) }}">
        {{ \App\field('work_cta_view', \App\mh_projects_listing_default('cta_view')) }}<span class="visually-hidden">{{ sprintf(__(': %s', 'sage'), $title) }}</span>
        <span class="shop-link__icon" aria-hidden="true">&rarr;</span>
      </a>
    </div>
  </div>
</article>
