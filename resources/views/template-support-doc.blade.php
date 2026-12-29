{{--
  Template Name: Support guide
  A guide synced from a product's docs repository (app/support-docs.php).
--}}
@extends('layouts.app')

@section('content')
  @while (have_posts())
    @php
      the_post();
      $pageId = get_the_ID();
      $product = (string) get_post_meta($pageId, '_mh_doc_product', true);
      $hub = \App\mh_docs_hub_page($product);
      $topics = $hub ? get_pages(['parent' => $hub->ID, 'sort_column' => 'menu_order,post_title']) : [];
      $ids = array_map(fn ($topic) => (int) $topic->ID, $topics);
      $at = array_search($pageId, $ids, true);
      $themeSlug = $product === 'cobbleandcandle' ? 'cobble_and_candle' : $product;
      $previous = is_int($at) && $at > 0 ? $topics[$at - 1] : null;
      $next = is_int($at) ? ($topics[$at + 1] ?? null) : ($topics[0] ?? null);
    @endphp

    <div class="doc pf-section">
      <div class="container wide">
        <nav class="doc__crumbs" aria-label="{{ __('Breadcrumb', 'sage') }}">
          <a href="{{ esc_url(\App\mh_support_page_url()) }}">{{ __('Support', 'sage') }}</a>
          @if ($hub && $hub->ID !== $pageId)
            <span aria-hidden="true">/</span>
            <a href="{{ esc_url(get_permalink($hub)) }}">{!! wp_kses_post(get_the_title($hub)) !!}</a>
          @endif
        </nav>

        <div class="doc__layout">
          <article class="doc__main">
            <h1 class="doc__title">{!! wp_kses_post(get_the_title()) !!}</h1>
            <div class="doc__body">
              @php(the_content())
            </div>

            @if ($previous || $next)
              <nav class="doc__pager" aria-label="{{ __('More guides', 'sage') }}">
                @if ($previous)
                  <a class="doc__prev" data-track="docs_view" data-track-category="support_guide" data-theme="{{ esc_attr($themeSlug) }}" data-theme-name="{{ esc_attr($themeSlug) }}" data-doc-type="owner_guide" href="{{ esc_url(get_permalink($previous)) }}"><span>{{ __('Previous', 'sage') }}</span>{!! wp_kses_post(get_the_title($previous)) !!}</a>
                @endif
                @if ($next)
                  <a class="doc__next" data-track="docs_view" data-track-category="support_guide" data-theme="{{ esc_attr($themeSlug) }}" data-theme-name="{{ esc_attr($themeSlug) }}" data-doc-type="owner_guide" href="{{ esc_url(get_permalink($next)) }}"><span>{{ __('Next', 'sage') }}</span>{!! wp_kses_post(get_the_title($next)) !!}</a>
                @endif
              </nav>
            @endif
          </article>

          @if ($topics)
            <aside class="doc__side">
              <details class="doc__topics" open>
                <summary>{{ __('All guides', 'sage') }}</summary>
                <ul>
                  @foreach ($topics as $topic)
                    <li>
                      <a href="{{ esc_url(get_permalink($topic)) }}" data-track="docs_view" data-track-category="support_guide" data-theme="{{ esc_attr($themeSlug) }}" data-theme-name="{{ esc_attr($themeSlug) }}" data-doc-type="owner_guide" @if ($topic->ID === $pageId) aria-current="page" @endif>{!! wp_kses_post(get_the_title($topic)) !!}</a>
                    </li>
                  @endforeach
                </ul>
              </details>
            </aside>
          @endif
        </div>
      </div>
    </div>
  @endwhile
@endsection
