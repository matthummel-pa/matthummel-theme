{{-- matthummel/project-browser: every project card with type pills (resources/js/work-tools.js). 3.90.0: no search, sort, view or tool filters. --}}
@php
  // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only filter from a public link.
  $cat = isset($_GET['cat']) ? sanitize_text_field(wp_unslash($_GET['cat'])) : '';
  $all = \App\mh_work_page_items();
  // Canonical (newest-first) position travels with each card so JS can restore it.
  foreach ($all as $i => $item) {
      $all[$i]['_order'] = $i;
  }
  $matches = static fn (array $p): bool => $cat === '' || ($p['cat'] ?? '') === $cat;
  $counts = [];
  foreach ($all as $item) {
      $key = (string) ($item['cat'] ?? '');
      if ($key === '') {
          continue;
      }
      $counts[$key] = ($counts[$key] ?? 0) + 1;
  }
  $cats = array_keys($counts);
  sort($cats);
  $pageUrl = (string) get_permalink();
  $shownCount = count(array_filter($all, $matches));
  $link = static fn (string $value): string => $value === '' ? $pageUrl : (string) add_query_arg('cat', rawurlencode($value), $pageUrl);
  $total = count($all);
  $label = static fn (string $key): string => trim((string) ($attributes[$key] ?? ''));
  $wrapper = trim('mh-data mh-project-browser '.($attributes['className'] ?? ''));
@endphp
@if ($total === 0)
  <div class="{{ $wrapper }}">
    <div class="work-empty" role="status">
      <div class="work-empty__icon" aria-hidden="true">{!! \App\mh_svg_icon('briefcase', 28) !!}</div>
      @if ($label('noProjectsTitle') !== '')
        <h3 class="work-empty__title">{{ $label('noProjectsTitle') }}</h3>
      @endif
      @if ($label('noProjectsText') !== '')
        <p class="work-empty__text">{{ $label('noProjectsText') }}</p>
      @endif
      @if ($label('noProjectsButton') !== '')
        <div class="work-empty__actions">
          <a class="btn" href="{{ esc_url(home_url('/contact/')) }}">
            {!! \App\mh_svg_icon('mail', 16) !!}
            {{ $label('noProjectsButton') }}
          </a>
        </div>
      @endif
    </div>
  </div>
@else
  <div class="{{ $wrapper }}" data-work-hub>
    {{-- Type filter: links that work without JS (?cat=…); work-tools.js filters the grid in place. --}}
    <nav class="filter-row" aria-label="{{ __('Filter by type', 'sage') }}" data-work-cats>
      <a class="filter-pill{{ $cat === '' ? ' is-active' : '' }}" href="{{ esc_url($link('')) }}" data-work-cat="" @if ($cat === '') aria-current="true" @endif>
        {{ __('All', 'sage') }} <span class="filter-count">{{ $total }}</span>
      </a>
      @foreach ($cats as $c)
        <a class="filter-pill{{ $cat === $c ? ' is-active' : '' }}" href="{{ esc_url($link($c)) }}" data-work-cat="{{ $c }}" @if ($cat === $c) aria-current="true" @endif>
          {{ $c }} <span class="filter-count">{{ (int) $counts[$c] }}</span>
        </a>
      @endforeach
    </nav>

    {{-- Every card is in the HTML; the ones outside the current type are hidden. --}}
    <div class="work-grid work-grid--roomy" data-work-grid>
      @foreach ($all as $p)
        @include('partials.work-card', [
          'p' => $p,
          'pageUrl' => $pageUrl,
          'order' => $p['_order'] ?? 0,
          'isHidden' => ! $matches($p),
          'detailed' => true,
        ])
      @endforeach
    </div>
    <div class="work-empty work-empty--compact" data-work-empty role="status" @if ($shownCount > 0) hidden @endif>
      <h3 class="work-empty__title">{{ $label('emptyTitle') }}</h3>
      <p class="work-empty__text">{{ $label('emptyText') }}</p>
      @if ($label('resetLabel') !== '')
        <div class="work-empty__actions">
          <a class="btn btn-outline" href="{{ esc_url($pageUrl) }}" data-work-reset>{{ $label('resetLabel') }}</a>
        </div>
      @endif
    </div>
  </div>
@endif
