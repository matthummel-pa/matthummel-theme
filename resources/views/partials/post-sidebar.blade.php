@php
  $postId  = $postId  ?? (int) get_the_ID();
  $summary = $summary ?? '';
  $toc     = $toc     ?? [];
  $popular = \App\mh_popular_posts(5, $postId);
@endphp
<aside class="post-sidebar" aria-label="Sidebar">

  {{-- AI-generated summary --}}
  @if ($summary !== '')
    <details class="side-card side-card--fold">
      <summary class="side-card-title">TL;DR</summary>
      <p class="side-summary">{{ $summary }}</p>
    </details>
  @endif

  {{-- Popular posts --}}
  @if ($popular)
    <section class="side-card" aria-labelledby="side-pop-h">
      <h2 id="side-pop-h" class="side-card-title">Popular</h2>
      <ul class="side-posts">
        @foreach ($popular as $p)
          <li>
            <a href="{{ esc_url($p['url']) }}">{{ $p['title'] }}</a>
            <span class="side-date">{{ $p['date'] }}</span>
          </li>
        @endforeach
      </ul>
    </section>
  @endif

</aside>
