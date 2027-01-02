{{--
  matthummel/cc-pricing: the Cobble & Candle plans and the Freemius checkout (data attributes read by resources/js/freemius-checkout.js).
  Plans, prices and Freemius ids come from the product catalog (resources/data/product-catalog.json), so a price change is one edit there.
  On a regular page it is the site's own plan picker, the one the project pages use (the project-page class is what its styles are scoped
  to). On a page that has a published child page "plans" (the sales page), its buttons say "Get plan" and go there instead of opening
  checkout. The old landing template does not load the site's CSS, so it has its own short version (styles: .mh-plans in cc-landing.css).
--}}
@php
  $slug = 'cobbleandcandle';
  $p = \App\mh_product_catalog_seed_data()[$slug] ?? [];
  $fs = \App\mh_project_freemius($slug);
  $tiers = $fs['tiers'] ?? [];
  $amount = static fn (string $s): string => number_format((float) preg_replace('/[^0-9.]/', '', $s), 2, '.', '');
  $tierNotes = [
    1 => __('Activate on 1 site', 'sage'),
    5 => __('Activate on up to 5 sites', 'sage'),
    0 => __('Activate on unlimited client sites', 'sage'),
  ];
  $onLanding = \App\page_template_key((int) get_queried_object_id()) === 'template-cc-landing.blade.php';
  $plansId = is_page() ? \App\mh_cc_plans_page_id((int) get_queried_object_id()) : 0;
  $plansUrl = $plansId === 0 ? '' : (string) get_permalink($plansId);
@endphp
@if ($fs && ! $onLanding)
  <div class="project-page mh-block-plans">
    <div class="container wide">
      @include('partials.freemius-buy', ['fs' => $fs, 'title' => $p['title'] ?? 'Cobble & Candle', 'plansUrl' => $plansUrl, 'freeSlug' => $slug])
    </div>
  </div>
@elseif ($fs)
  {{-- On the landing page this is a short version of the same picker, in the same matthummel.com look. Checkout lives on the plans page; if that
       page is not published, the buttons open checkout here instead, so the section never dead-ends. --}}
  <section class="mh-plans" id="buy" aria-labelledby="cc-pricing-h"
    @if ($plansUrl === '')
      data-fs-checkout
      data-product="{{ esc_attr($fs['product_id']) }}"
      data-plan="{{ esc_attr($fs['plan_id']) }}"
      data-key="{{ esc_attr($fs['public_key']) }}"
      data-account="{{ esc_url($fs['account_url']) }}"
      data-title="{{ $p['title'] ?? 'Cobble & Candle' }}"
      data-subtitle="{{ __('A yearly license. Freemius emails your receipt and key. I never see the card.', 'sage') }}"
      data-modal-title="{{ sprintf(__('Checkout, %s', 'sage'), $p['title'] ?? __('Cobble & Candle', 'sage')) }}"
      @if ($fs['sandbox'] !== null)
        data-sandbox-token="{{ esc_attr($fs['sandbox']['token']) }}"
        data-sandbox-ctx="{{ esc_attr($fs['sandbox']['ctx']) }}"
      @endif
    @endif
  >
    <div class="cc-wrap" id="pricing">
      <p class="mh-plans__brand">Matt Hummel</p>
      <h2 id="cc-pricing-h">{{ __('Choose a plan', 'sage') }}</h2>
      <p class="mh-plans__intro">{{ __('Every plan is the whole theme, with a year of updates and email support from me. Pick by how many sites you run.', 'sage') }}</p>
      <ul class="mh-plans__grid">
        @foreach ($tiers as $tier)
          @php
            $count = (int) $tier['licenses'];
            $spoken = sprintf(__('%1$s, %2$s per year', 'sage'), $tier['label'], $tier['price']);
          @endphp
          <li class="mh-plan">
            <h3>{{ $tier['label'] }}</h3>
            <p class="mh-plan__price"><strong>{{ $tier['price'] }}</strong> {{ __('per year', 'sage') }}</p>
            <p>{{ $tierNotes[$count] ?? '' }}</p>
            @if ($plansUrl !== '')
              <a class="mh-plan__btn" href="{{ esc_url($plansUrl) }}#buy" data-cc-track="pricing_get_plan">{{ __('Get plan', 'sage') }}<span class="cc-vh">, {{ $spoken }}</span></a>
            @else
              <button type="button" class="mh-plan__btn" data-fs-buy data-licenses="{{ $count }}" data-plan-label="{{ esc_attr($tier['label']) }}" data-price="{{ esc_attr($amount($tier['price'])) }}">{{ __('Buy', 'sage') }}<span class="cc-vh">, {{ $spoken }}</span></button>
            @endif
          </li>
        @endforeach
      </ul>
      <p class="mh-plans__status" data-fs-status role="status" hidden></p>
      <p class="mh-plans__fine">
        {{ __('Plans renew once a year. If you stop, your site keeps working; updates and support end. If the theme has a bug I can’t resolve, you get a refund within 30 days.', 'sage') }}
        <a href="{{ esc_url(home_url('/refunds/')) }}">{{ __('Refund policy', 'sage') }}</a>,
        <a href="{{ esc_url(home_url('/license/')) }}">{{ __('license', 'sage') }}</a>,
        <a href="{{ esc_url(home_url('/terms/#terms-store-heading')) }}">{{ __('terms', 'sage') }}</a>.
      </p>
    </div>
  </section>
@endif
