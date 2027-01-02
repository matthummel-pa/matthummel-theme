{{-- Freemius plan picker on a project page. Expects $fs from \App\mh_project_freemius() and $title. Checkout opens in an overlay, so there is no cart or checkout page.
  Optional $plansUrl: a page that holds this picker. The buttons then say "Get plan" and link there, and no checkout loads here.
  Optional $freeSlug: product whose free edition is offered under the plans, when its zip is published. --}}
@php
  $plansUrl = (string) ($plansUrl ?? '');
  $freeSlug = (string) ($freeSlug ?? '');
  $freeEditionUrl = $freeSlug === '' ? '' : \App\mh_project_free_edition_url($freeSlug);
  $freeNote = $freeEditionUrl === '' ? '' : trim((string) (\App\mh_product_catalog_seed_data()[$freeSlug]['free_edition']['note'] ?? ''));
  $trackTheme = str_replace('-', '_', sanitize_title(str_replace('&', ' and ', wp_specialchars_decode((string) $title, ENT_QUOTES))));
@endphp
<section class="project-section fs-buy" id="buy" aria-labelledby="fs-buy-heading"
  @if ($plansUrl === '')
  data-fs-checkout
  data-product="{{ esc_attr($fs['product_id']) }}"
  data-plan="{{ esc_attr($fs['plan_id']) }}"
  data-key="{{ esc_attr($fs['public_key']) }}"
  data-account="{{ esc_url($fs['account_url']) }}"
  data-title="{{ $title }}"
  data-subtitle="{{ __('A yearly license. Freemius emails your receipt and key. I never see the card.', 'sage') }}"
  data-modal-title="{{ sprintf(__('Checkout, %s', 'sage'), $title) }}"
  @if ($fs['sandbox'] !== null)
    data-sandbox-token="{{ esc_attr($fs['sandbox']['token']) }}"
    data-sandbox-ctx="{{ esc_attr($fs['sandbox']['ctx']) }}"
  @endif
  @endif
>
  @php
    // Per-site price from the plan's own numbers; "best value" is only the lowest per-site price, nothing invented.
    $perSite = [];
    foreach ($fs['tiers'] as $i => $tier) {
      $amount = (float) preg_replace('/[^0-9.]/', '', (string) $tier['price']);
      $count = (int) $tier['licenses'];
      if ($amount > 0 && $count > 0) {
        $perSite[$i] = $amount / $count;
      }
    }
    $bestTier = count($perSite) > 1 ? (int) array_search(min($perSite), $perSite, true) : null;
    $included = [
      __('A year of updates', 'sage'),
      __('Email support from me', 'sage'),
      __('30-day refund if I can’t fix a problem', 'sage'),
    ];
  @endphp
  <div class="project-section__head">
    <p class="eyebrow">{{ __('Pricing', 'sage') }}</p>
    <h2 id="fs-buy-heading" class="display-title is-section">{{ __('Choose a plan', 'sage') }}</h2>
    <p class="project-section__intro">{{ __('Pick how many sites you will run it on. Every plan is a yearly license paid by card, and Freemius sends your receipt and license key.', 'sage') }}</p>
  </div>

  <ul class="fs-tiers">
    @foreach ($fs['tiers'] as $i => $tier)
      @php
        $count = (int) $tier['licenses'];
        $perSiteLabel = isset($perSite[$i]) && $count > 1 ? sprintf(__('About $%s per site', 'sage'), number_format($perSite[$i], 2)) : '';
      @endphp
      <li class="fs-tier{{ $bestTier === $i ? ' is-best' : '' }}">
        @if ($bestTier === $i)
          <span class="fs-tier__badge">{{ __('Lowest price per site', 'sage') }}</span>
        @endif
        <div class="fs-tier__count" aria-hidden="true">
          <strong>{{ $count === 0 ? '∞' : $count }}</strong>
          <span>{{ $count === 0 ? __('sites', 'sage') : _n('site', 'sites', $count, 'sage') }}</span>
        </div>
        <h3 class="fs-tier__name">{{ $tier['label'] }}</h3>
        <p class="fs-tier__for">
          @if ($count === 0)
            {{ __('Use it on as many of your sites as you like.', 'sage') }}
          @elseif ($count === 1)
            {{ __('One site, one license key.', 'sage') }}
          @else
            {{ sprintf(__('Up to %d sites, one license key.', 'sage'), $count) }}
          @endif
        </p>
        <p class="fs-tier__price">
          <strong>{{ $tier['price'] }}</strong>
          <span>{{ __('per year', 'sage') }}</span>
        </p>
        @if ($perSiteLabel !== '')
          <p class="fs-tier__per">{{ $perSiteLabel }}</p>
        @endif
        <ul class="fs-tier__list">
          @foreach ($included as $line)
            <li>{{ $line }}</li>
          @endforeach
        </ul>
        @if ($plansUrl !== '')
          <a class="btn fs-tier__buy" href="{{ esc_url($plansUrl) }}#buy" data-track="cta_click" data-track-category="pricing" data-theme="{{ $trackTheme }}" data-cta-text="{{ __('Get plan', 'sage') }}" data-cta-location="sales_page_plans">
            {{ __('Get plan', 'sage') }}<span class="visually-hidden"> {{ sprintf(__('%1$s, %2$s per year', 'sage'), $tier['label'], $tier['price']) }}</span>
          </a>
        @else
          <button type="button" class="btn fs-tier__buy" data-fs-buy data-licenses="{{ (int) $tier['licenses'] }}" data-plan-label="{{ esc_attr($tier['label']) }}" data-price="{{ esc_attr(number_format((float) preg_replace('/[^0-9.]/', '', $tier['price']), 2, '.', '')) }}">
            {{ __('Buy', 'sage') }}<span class="visually-hidden"> {{ sprintf(__('%1$s, %2$s per year', 'sage'), $tier['label'], $tier['price']) }}</span>
            {!! \App\mh_svg_icon('cart', 15) !!}
          </button>
        @endif
      </li>
    @endforeach
  </ul>

  <p class="fs-buy__note" role="status" data-fs-status hidden></p>
  @if ($freeEditionUrl !== '')
    <p class="fs-buy__account">
      <a class="btn btn-outline" href="{{ esc_url($freeEditionUrl) }}" rel="noopener" data-track="cta_click" data-track-category="pricing" data-theme="{{ $trackTheme }}" data-cta-text="{{ __('Download for free', 'sage') }}" data-cta-location="plans_free_edition"{!! \App\mh_download_dialog_attrs($freeSlug, $title, $freeEditionUrl) !!}>
        {!! \App\mh_svg_icon('download', 15) !!}
        {{ __('Download for free', 'sage') }}<span class="visually-hidden"> {{ sprintf(__('%s free edition (zip)', 'sage'), $title) }}</span>
      </a>
    </p>
    @if ($freeNote !== '')
      <p class="fs-buy__note">{{ $freeNote }}</p>
    @endif
  @endif
  <p class="fs-buy__note">{{ __('If it has a bug or problem I can’t resolve, you get a refund within 30 days.', 'sage') }}</p>
  <p class="fs-buy__account">
    <a class="btn btn-outline" href="{{ esc_url($fs['account_url']) }}">
      {{ __('Already bought? Open your account', 'sage') }}
      {!! \App\mh_svg_icon('user', 15) !!}
    </a>
  </p>
</section>
