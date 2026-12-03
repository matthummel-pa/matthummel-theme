{{-- matthummel/site-check: live AI search and security checks for this site. Results come from mh_site_check_results(), which the site refreshes in the background. --}}
@php
  $results = \App\mh_site_check_results();
  $showSecurity = (bool) ($attributes['showSecurity'] ?? true);
  $groups = array_values(array_filter(
    $results['groups'],
    static fn (array $group): bool => $showSecurity || $group['id'] !== 'security'
  ));
  $checked = (int) $results['checked'];
  // The status is a word as well as a colour, so it never relies on colour alone.
  $labels = [
    'pass' => __('Pass', 'sage'),
    'fail' => __('Fail', 'sage'),
    'unknown' => __('Not checked', 'sage'),
  ];
@endphp
<div class="{{ trim('mh-data mh-site-check '.($attributes['className'] ?? '')) }}">
  @foreach ($groups as $group)
    <section class="mh-site-check__group" aria-labelledby="mh-site-check-{{ $group['id'] }}">
      <h3 class="mh-site-check__title" id="mh-site-check-{{ $group['id'] }}">{{ $group['title'] }}</h3>
      <ul class="mh-site-check__list">
        @foreach ($group['checks'] as $check)
          <li class="mh-site-check__item">
            <span class="mh-site-check__status is-{{ $check['status'] }}">{{ $labels[$check['status']] ?? $labels['unknown'] }}</span>
            <span class="mh-site-check__text">
              <strong>{{ $check['label'] }}</strong>
              <span class="mh-site-check__note">{{ $check['note'] }}</span>
            </span>
          </li>
        @endforeach
      </ul>
    </section>
  @endforeach
  <p class="mh-site-check__meta">
    @if ($groups === [])
      {{ __('The first check is running. Reload this page in a minute.', 'sage') }}
    @endif
    @if ($checked > 0)
      {{ __('Checked by this site on', 'sage') }}
      <time datetime="{{ wp_date('c', $checked) }}">{{ wp_date(get_option('date_format').' '.get_option('time_format'), $checked) }}</time>.
    @endif
    {{ __('It runs these checks again twice a day.', 'sage') }}
  </p>
</div>
