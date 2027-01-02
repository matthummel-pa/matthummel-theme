{{--
  matthummel/cc-pricing: the Cobble & Candle plans and the Freemius checkout (data attributes read by resources/js/freemius-checkout.js).
  Plans, prices and Freemius ids come from the product catalog (resources/data/product-catalog.json), so a price change is one edit there.
  On a regular page it is the site's own plan picker, the one the project pages use (the project-page class is what its styles are scoped
  to). On a page that has a published child page "plans" (the sales page), its buttons say "Get plan" and go there instead of opening
  checkout.
--}}
@php
  $slug = 'cobbleandcandle';
  $p = \App\mh_product_catalog_seed_data()[$slug] ?? [];
  $fs = \App\mh_project_freemius($slug);
  $plansId = is_page() ? \App\mh_cc_plans_page_id((int) get_queried_object_id()) : 0;
  $plansUrl = $plansId === 0 ? '' : (string) get_permalink($plansId);
@endphp
@if ($fs)
  <div class="project-page mh-block-plans">
    <div class="container wide">
      @include('partials.freemius-buy', ['fs' => $fs, 'title' => $p['title'] ?? 'Cobble & Candle', 'plansUrl' => $plansUrl, 'freeSlug' => $slug])
    </div>
  </div>
@endif
