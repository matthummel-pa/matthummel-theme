@php
  $writeId = $writeId ?? \App\mh_writing_id();
  $writeUrl = $writeUrl ?? ($writeId ? get_permalink($writeId) : home_url('/blog/'));
  $hideSearch = ! empty($hideSearch);
  $searchPlaceholder = trim((string) ($searchPlaceholder ?? '')) ?: \App\field('write_search_ph', __('Search posts', 'sage'), $writeId);
  $found = (int) $GLOBALS['wp_query']->found_posts;
  $total = \App\mh_published_post_count();
  if (is_search()) {
    $countLabel = sprintf(_n('%d result', '%d results', $found, 'sage'), $found);
  } elseif (is_category() || is_tag() || is_date()) {
    $countLabel = sprintf(_n('%d post', '%d posts', $found, 'sage'), $found);
  } else {
    $countLabel = sprintf(_n('%d post', '%d posts', $total, 'sage'), $total);
  }
@endphp
<div class="write-tools" data-write-tools>
  @if (! $hideSearch)
    <div class="search-wrap search-wrap--inline">
      @include('forms.search', ['placeholder' => $searchPlaceholder])
    </div>
  @endif
  <div class="write-tool-actions">
    <p class="write-count" role="status" data-journal-region="count">{{ $countLabel }}</p>
  </div>
</div>
