{{--
  Template Name: Support
  HTML documentation hub for themes and plugins (ThemeForest-style guides).
--}}
@extends('layouts.app')

@php
  $products = \App\mh_support_hub_products();
  $isLocal = fn (string $url): bool => str_starts_with($url, home_url('/'));
  $contactUrl = home_url('/contact/');
@endphp

@section('content')

@component('partials.page-hero', ['extra' => 'page-header--support'])
  <p class="eyebrow">{{ \App\field('support_kicker', __('Support', 'sage')) }}</p>
  <h1 class="display-title is-hero">{{ \App\field('support_h1', __('Theme & plugin documentation', 'sage')) }}</h1>
  <p class="lead">{{ \App\field('support_lede', __('HTML guides for the themes and plugins I publish. Open a page in the browser; GitHub issues stay for reproducible bugs.', 'sage')) }}</p>
  <div class="page-header-split__actions">
    <a class="btn" href="{{ esc_url($contactUrl) }}">{{ \App\field('support_contact_label', __('Say hello', 'sage')) }}</a>
  </div>
@endcomponent

<section class="pf-section work-guide" aria-labelledby="support-intro-heading">
  <div class="container wide">
    <h2 id="support-intro-heading" class="display-title is-section">
      {{ \App\field('support_intro_h2', __('How this works', 'sage')) }}
    </h2>
    <p class="lead work-guide__intro">{{ \App\field('support_intro_p', __('Each concept links to viewable HTML docs (install, Customizer, FAQ) hosted from the repo. Contact me if you want one installed or customized.', 'sage')) }}</p>
    @if ($products !== [])
      {{-- 3.90.0: pick a product first, then read only its guides. --}}
      <nav class="support-picker" aria-label="{{ __('Choose a product', 'sage') }}">
        <ul>
          @foreach ($products as $product)
            <li>
              <a href="#{{ esc_attr($product['slug']) }}">
                <span class="support-picker__name">{{ $product['title'] }}</span>
                <span class="support-picker__type">{{ $product['type'] === 'plugin' ? __('WordPress plugin', 'sage') : __('WordPress theme', 'sage') }}</span>
              </a>
            </li>
          @endforeach
        </ul>
      </nav>
    @endif
  </div>
</section>

<div class="support-body pf-section">
  <div class="container wide support-body__stack">
    @forelse ($products as $product)
      @php($themeSlug = $product['slug'] === 'cobbleandcandle' ? 'cobble_and_candle' : $product['slug'])
      <section class="support-product" id="{{ esc_attr($product['slug']) }}" aria-labelledby="support-{{ esc_attr($product['slug']) }}-title">
        <header class="support-product__head">
          <div class="support-product__titles">
            <p class="support-product__eyebrow">
              {{ $product['type'] === 'plugin' ? __('WordPress plugin', 'sage') : __('WordPress theme', 'sage') }}
              @if ($product['version'] !== '')
                <span aria-hidden="true">·</span> v{{ $product['version'] }}
              @endif
            </p>
            <h2 id="support-{{ esc_attr($product['slug']) }}-title" class="support-product__title">{{ $product['title'] }}</h2>
            @if ($product['blurb'] !== '')
              <p class="support-product__blurb">{{ $product['blurb'] }}</p>
            @endif
          </div>
          <div class="support-product__actions">
            @if ($product['hub'] !== '')
              <a class="btn" href="{{ esc_url($product['hub']) }}" data-track="docs_view" data-track-category="support" data-theme="{{ esc_attr($themeSlug) }}" data-theme-name="{{ esc_attr($themeSlug) }}" data-doc-type="owner_guide" @unless ($isLocal($product['hub'])) rel="noopener" target="_blank" @endunless>
                {{ __('Open the docs', 'sage') }}@unless ($isLocal($product['hub']))<span class="visually-hidden"> {{ __('(opens in a new window)', 'sage') }}</span>@endunless <span aria-hidden="true">{{ $isLocal($product['hub']) ? '→' : '↗' }}</span>
              </a>
            @endif
            @if ($product['demo'] !== '')
              <a class="h-text-arrow" href="{{ esc_url($product['demo']) }}" data-track="demo_view" data-track-category="support" data-theme="{{ esc_attr($themeSlug) }}" data-theme-name="{{ esc_attr($themeSlug) }}" rel="noopener" target="_blank">
                {{ __('Live demo', 'sage') }}<span class="visually-hidden"> {{ __('(opens in a new window)', 'sage') }}</span> <span aria-hidden="true">↗</span>
              </a>
            @endif
          </div>
        </header>

        @if ($product['guides'] !== [])
          <h3 class="support-product__sub">{{ __('Guides', 'sage') }}</h3>
          <ul class="support-guide-grid">
            @foreach ($product['guides'] as $guide)
              <li>
                <a class="support-guide-card" href="{{ esc_url($guide['url']) }}" data-track="docs_view" data-track-category="support" data-theme="{{ esc_attr($themeSlug) }}" data-theme-name="{{ esc_attr($themeSlug) }}" data-doc-type="owner_guide" @unless ($isLocal($guide['url'])) rel="noopener" target="_blank" @endunless>
                  <span class="support-guide-card__title">{{ $guide['label'] }}@unless ($isLocal($guide['url']))<span class="visually-hidden"> {{ __('(opens in a new window)', 'sage') }}</span>@endunless <span aria-hidden="true">{{ $isLocal($guide['url']) ? '→' : '↗' }}</span></span>
                  @if (! empty($guide['blurb']))
                    <span class="support-guide-card__blurb">{{ $guide['blurb'] }}</span>
                  @endif
                </a>
              </li>
            @endforeach
          </ul>
        @elseif ($product['docs'] !== [])
          <h3 class="support-product__sub">{{ __('Documentation', 'sage') }}</h3>
          <ul class="support-doc-list">
            @foreach ($product['docs'] as $doc)
              <li>
                <a href="{{ esc_url($doc['url']) }}" rel="noopener" target="_blank">{{ $doc['label'] }}<span class="visually-hidden"> {{ __('(opens in a new window)', 'sage') }}</span> <span aria-hidden="true">↗</span></a>
              </li>
            @endforeach
          </ul>
        @endif

        <p class="support-product__meta">
          <a href="{{ esc_url($product['project_url']) }}">{{ __('Project page', 'sage') }}</a>
          @if ($product['github'] !== '')
            <a href="{{ esc_url($product['github']) }}" rel="noopener" target="_blank">{!! \App\mh_svg_icon('github', 14) !!} {{ __('Repository', 'sage') }}<span class="visually-hidden"> {{ __('(opens in a new window)', 'sage') }}</span></a>
          @endif
          @if ($product['support'] !== '')
            <a href="{{ esc_url($product['support']) }}" @unless ($isLocal($product['support'])) rel="noopener" target="_blank" @endunless>{{ __('Support notes', 'sage') }}@unless ($isLocal($product['support']))<span class="visually-hidden"> {{ __('(opens in a new window)', 'sage') }}</span>@endunless <span aria-hidden="true">{{ $isLocal($product['support']) ? '→' : '↗' }}</span></a>
          @endif
          @if ($product['github'] !== '')
            <a href="{{ esc_url(rtrim($product['github'], '/').'/issues') }}" rel="noopener" target="_blank">{{ __('GitHub issues', 'sage') }}<span class="visually-hidden"> {{ __('(opens in a new window)', 'sage') }}</span> <span aria-hidden="true">↗</span></a>
          @endif
        </p>
      </section>
    @empty
      <p class="lead">{{ __('Documentation will appear here when themes or plugins are listed.', 'sage') }}</p>
    @endforelse

    <aside class="support-help" aria-labelledby="support-help-heading">
      <h2 id="support-help-heading" class="display-title is-section">{{ __('Need a hand beyond the docs?', 'sage') }}</h2>
      <p class="lead">{{ __('Need install, branding, or a custom build? Write. Bug reports with WordPress version, PHP version, and theme version belong on GitHub.', 'sage') }}</p>
      <div class="support-help__actions">
        <a class="btn" href="{{ esc_url($contactUrl) }}">{{ __('Say hello', 'sage') }}</a>
      </div>
    </aside>
  </div>
</div>

@endsection
