{{--
  Template Name: Cobble & Candle sales page
  The Cobble & Candle sales page in the site's own design: site header, footer and styles, with the copy as page blocks.
  It is a block page plus the Product data for search engines. Old product URLs redirect to the page that uses this template
  (mh_product_landing_templates). It replaces template-cc-landing, which had its own look.
--}}
@extends('layouts.app')

@php
  $p = \App\mh_product_catalog_seed_data()['cobbleandcandle'] ?? [];
  $tiers = \App\mh_project_freemius('cobbleandcandle')['tiers'] ?? [];
  $amount = static fn (string $s): string => number_format((float) preg_replace('/[^0-9.]/', '', $s), 2, '.', '');
  // Built here and not in the echo below: inside echo tags Blade reads the "@context" key as its own directive.
  $productLd = $tiers === [] ? [] : [
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    'name' => 'Cobble & Candle',
    'description' => (string) ($p['seo_description'] ?? ''),
    'brand' => ['@type' => 'Brand', 'name' => 'Cobble & Candle'],
    'image' => esc_url(\App\mh_product_image_url((string) ($p['screenshots'][0][0] ?? ''))),
    'offers' => [
      '@type' => 'AggregateOffer',
      'priceCurrency' => 'USD',
      'lowPrice' => $amount((string) $tiers[0]['price']),
      'highPrice' => $amount((string) $tiers[count($tiers) - 1]['price']),
      'offerCount' => count($tiers),
      'url' => get_permalink((int) get_queried_object_id()),
    ],
  ];
@endphp

@section('content')
  <div class="mh-sales-page">
    @while (have_posts())
      @php(the_post())
      @include('partials.block-page')
    @endwhile
  </div>
  @if ($productLd !== [])
    <script type="application/ld+json">{!! wp_json_encode($productLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
  @endif
@endsection
