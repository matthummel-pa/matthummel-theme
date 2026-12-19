{{--
  PageSpeed Insights scores for a product's live demo (App\mh_project_pagespeed()).
  Real numbers from one recorded run, never "expected" scores: the date, the report and a fresh test sit right under them.
  Bands follow Lighthouse: 90–100 good, 50–89 needs work, 0–49 poor.
--}}
@php
  $deviceLabels = ['mobile' => __('Mobile', 'sage'), 'desktop' => __('Desktop', 'sage')];
  $otherLabels = ['accessibility' => __('Accessibility', 'sage'), 'best_practices' => __('Best practices', 'sage'), 'seo' => __('SEO', 'sage')];
  $band = static fn (int $score): string => $score >= 90 ? 'good' : ($score >= 50 ? 'ok' : 'poor');
  $testedAt = strtotime($pagespeed['tested'].' 12:00:00 UTC');
  $testedLabel = $testedAt ? wp_date(get_option('date_format'), $testedAt) : $pagespeed['tested'];
  $host = (string) wp_parse_url($pagespeed['url'], PHP_URL_HOST);
@endphp
<section class="project-section project-speed" id="project-speed" aria-labelledby="project-speed-title">
  <div class="project-section__head">
    <p class="eyebrow">{{ __('Speed', 'sage') }}</p>
    <h2 id="project-speed-title" class="display-title is-section">{{ __('PageSpeed Insights on the live demo', 'sage') }}</h2>
  </div>
  <div class="project-speed__grid">
    @foreach ($pagespeed['devices'] as $device => $scores)
      <div class="project-speed__device">
        <h3 class="project-speed__device-name">{{ $deviceLabels[$device] ?? $device }}</h3>
        <p class="project-speed__perf">
          <span class="project-speed__ring is-{{ $band($scores['performance']) }}" style="--score: {{ (int) $scores['performance'] }}" aria-hidden="true">{{ (int) $scores['performance'] }}</span>
          <span class="project-speed__perf-label">
            <span class="visually-hidden">{{ sprintf(__('%1$s performance score: %2$d out of 100', 'sage'), $deviceLabels[$device] ?? $device, (int) $scores['performance']) }}</span>
            <span aria-hidden="true">{{ __('Performance', 'sage') }}</span>
          </span>
        </p>
        <ul class="project-speed__rest">
          @foreach ($otherLabels as $key => $label)
            <li><span>{{ $label }}</span> <strong>{{ (int) $scores[$key] }}</strong></li>
          @endforeach
        </ul>
      </div>
    @endforeach
  </div>
  <p class="project-speed__meta">
    {{ sprintf(__('Tested %1$s on %2$s. Your host, plugins, and content will change your own numbers.', 'sage'), $testedLabel, $host) }}
  </p>
  <p class="project-speed__links">
    @if ($pagespeed['report'] !== '')
      <a href="{{ esc_url($pagespeed['report']) }}" rel="noopener" target="_blank">{{ __('See the report', 'sage') }}<span class="visually-hidden">{{ __(' (opens in a new window)', 'sage') }}</span> <span aria-hidden="true">↗</span></a>
    @endif
    <a href="{{ esc_url($pagespeed['retest']) }}" rel="noopener" target="_blank">{{ __('Test it yourself', 'sage') }}<span class="visually-hidden">{{ __(' (opens in a new window)', 'sage') }}</span> <span aria-hidden="true">↗</span></a>
  </p>
</section>
