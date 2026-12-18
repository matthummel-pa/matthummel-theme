@php
  $thumb = \App\mh_post_card_image(get_the_ID());
  $minutes = \App\mh_reading_minutes(get_the_ID());
  $cats = get_the_category();
  $journalCats = [];
  if ($cats && ! is_wp_error($cats)) {
    $seen = [];
    foreach ($cats as $cat) {
      $slug = strtolower((string) $cat->slug);
      // Not $name: partials.read-more reads $name as the post title for its screen-reader text.
      $catName = trim((string) $cat->name);
      if ($catName === '' || $slug === 'uncategorized' || isset($seen[$slug])) {
        continue;
      }
      $seen[$slug] = true;
      $journalCats[] = $cat;
    }
  }
  $hasCode = \App\mh_post_has_code(get_the_ID());
  $updated = \App\mh_post_updated(get_the_ID());
  // One pill per card; the rest of the categories live on the post page.
  $cardCat = \App\mh_primary_category($journalCats, (int) get_the_ID());
@endphp
<article @php(post_class(['post-card']))>
  @if ($thumb !== '')
    <span class="post-shot" aria-hidden="true">
      <img src="{{ esc_url($thumb) }}" alt="" width="960" height="540" loading="lazy" decoding="async">
    </span>
  @else
    <span class="post-shot post-shot--fallback" aria-hidden="true">
      <span class="post-shot-fallback">{{ wp_trim_words(\App\mh_post_title(), 4, '') }}</span>
    </span>
  @endif
  <div class="post-body">
    <p class="post-meta">
      <time datetime="{{ get_post_time('c', true) }}">{{ get_the_date() }}</time>
      <span aria-hidden="true"> · </span>
      {{ sprintf(_n('%d min read', '%d min read', $minutes, 'sage'), $minutes) }}
      @if ($updated)
        <span aria-hidden="true"> · </span>
        <span class="post-updated">{{ __('Updated', 'sage') }} <time datetime="{{ $updated['iso'] }}">{{ $updated['label'] }}</time></span>
      @endif
      @if ($hasCode)
        <span class="post-badge">{{ __('Code', 'sage') }}</span>
      @endif
    </p>

    @if ($cardCat)
      <div class="post-cats project-type-row">
        <a class="post-cat project-cat-pill" href="{{ esc_url(get_category_link($cardCat)) }}">{{ wp_specialchars_decode($cardCat->name, ENT_QUOTES) }}</a>
      </div>
    @endif

    <h2 class="post-card-title"><a href="{{ esc_url(get_permalink()) }}">{{ $title }}</a></h2>

    <div class="post-card-excerpt">
      @php(the_excerpt())
    </div>

    @include('partials.read-more')
  </div>
</article>
