{{-- matthummel/card: uses the About service-card classes so it takes the theme card recipe as is.
  A link that ends the last paragraph ("... See theme development.") is shown as a button under the copy, like the theme cards.
  Cards that hold a list of links keep the list. --}}
@php
  $icon = sanitize_key((string) ($attributes['icon'] ?? ''));
  $number = trim((string) ($attributes['number'] ?? ''));
  $body = (string) $content;
  $cta = null;
  $hasList = (bool) preg_match('/<(ul|ol)\b/i', $body);
  if (! $hasList && preg_match('/(<p\b[^>]*>|<br\s*\/?>\s*|[.!?]\s+)(<a\b[^>]*\bhref="([^"]+)"[^>]*>((?:(?!<a\b|<\/a>).)*)<\/a>)\s*[.!]?\s*(<\/p>)\s*$/is', $body, $m, PREG_OFFSET_CAPTURE)) {
    // Only a link that starts a sentence or a paragraph becomes the button, and only one link wide: a sentence with links in the
    // middle of it stays as text. (3.46.1: the old pattern could swallow everything from the first link to the last.)
    $label = trim(html_entity_decode(wp_strip_all_tags($m[4][0]), ENT_QUOTES));
    $label = rtrim($label, ". \t\n");
    if ($label !== '') {
      $cta = ['url' => html_entity_decode($m[3][0], ENT_QUOTES), 'label' => $label, 'blank' => (bool) preg_match('/target="_blank"/i', $m[2][0])];
      $body = substr($body, 0, $m[2][1]).$m[5][0];
      // A paragraph that held only the link is now empty.
      $body = preg_replace('/<p[^>]*>\s*<\/p>\s*$/i', '', $body);
    }
  }
  // A list card ends with a paragraph of links ("Custom themes · Plugins and features"). Each link becomes a button: the first
  // is the main one, the rest are outlined.
  $ctas = [];
  if ($hasList && preg_match('/<p\b[^>]*>((?:\s*<a\b[^>]*\bhref="[^"]+"[^>]*>(?:(?!<\/a>).)*<\/a>\s*(?:[·|•,]\s*)?)+)<\/p>\s*$/isu', $body, $gm, PREG_OFFSET_CAPTURE)
    && preg_match_all('/<a\b([^>]*)\bhref="([^"]+)"([^>]*)>((?:(?!<\/a>).)*)<\/a>/is', $gm[1][0], $links, PREG_SET_ORDER)) {
    foreach ($links as $link) {
      $text = rtrim(trim(html_entity_decode(wp_strip_all_tags($link[4]), ENT_QUOTES)), '. ');
      if ($text !== '') {
        $ctas[] = ['url' => html_entity_decode($link[2], ENT_QUOTES), 'label' => $text, 'blank' => (bool) preg_match('/target="_blank"/i', $link[1].$link[3])];
      }
    }
    if ($ctas) {
      $body = substr($body, 0, $gm[0][1]);
    }
  }
@endphp
<article class="{{ trim('about-svc-card mh-card '.($hasList ? 'about-svc-card--list ' : '').($cta ? 'about-svc-card--cta ' : '').($attributes['className'] ?? '')) }}">
  @if ($number !== '')
    <span class="about-svc-card__n" aria-hidden="true">{{ $number }}</span>
  @endif
  @if ($icon !== '')
    <div class="about-svc-card__icon" aria-hidden="true">{!! \App\mh_svg_icon($icon, 28) !!}</div>
  @endif
  <div class="about-svc-card__copy">{!! wp_kses_post($body) !!}</div>
  @if ($ctas)
    <p class="about-svc-card__cta about-svc-card__cta--group">
      @foreach ($ctas as $i => $c)
        <a class="about-svc-card__btn{{ $i > 0 ? ' about-svc-card__btn--ghost' : '' }}" href="{{ esc_url($c['url']) }}"@if ($c['blank']) rel="noopener" target="_blank"@endif>{{ $c['label'] }}</a>
      @endforeach
    </p>
  @endif
  @if ($cta)
    <p class="about-svc-card__cta">
      <a class="shop-link shop-link--forward" href="{{ esc_url($cta['url']) }}"@if ($cta['blank']) rel="noopener" target="_blank"@endif>{{ $cta['label'] }} <span class="shop-link__icon" aria-hidden="true">&rarr;</span></a>
    </p>
  @endif
</article>
