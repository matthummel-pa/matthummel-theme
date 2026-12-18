{{-- matthummel/lab-card: one experiment on the Labs page. Every value is a block attribute, edited in the sidebar.
  Uses the project card recipe (.work-card) so Labs and Projects look like one family; the status badge is the difference. --}}
@php
  $name = trim((string) ($attributes['name'] ?? ''));
  $summary = trim((string) ($attributes['summary'] ?? ''));
  $testing = trim((string) ($attributes['testing'] ?? ''));
  $statuses = [
    'prototype' => __('Prototype', 'sage'),
    'in-progress' => __('In Progress', 'sage'),
    'live-experiment' => __('Live Experiment', 'sage'),
    'coming-soon' => __('Coming Soon', 'sage'),
  ];
  $status = (string) ($attributes['status'] ?? 'coming-soon');
  $status = isset($statuses[$status]) ? $status : 'coming-soon';
  $stack = array_values(array_filter(array_map('trim', explode(',', (string) ($attributes['stack'] ?? ''))), 'strlen'));
  $demo = esc_url_raw(trim((string) ($attributes['demoUrl'] ?? '')));
  $repo = esc_url_raw(trim((string) ($attributes['repoUrl'] ?? '')));
  $journal = esc_url_raw(trim((string) ($attributes['journalUrl'] ?? '')));
  $isEditorPreview = defined('REST_REQUEST') && REST_REQUEST;
@endphp
@if ($name === '')
  @if ($isEditorPreview)
    <p class="lab-card__hint">{{ __('Lab card: add the experiment name in the block sidebar.', 'sage') }}</p>
  @endif
@else
  <article class="{{ trim('work-card mh-card lab-card '.($attributes['className'] ?? '')) }}">
    <div class="work-body">
      <p class="lab-card__status lab-card__status--{{ $status }}">
        <span class="visually-hidden">{{ __('Status:', 'sage') }} </span>{{ $statuses[$status] }}
      </p>
      {{-- H3: lab cards sit under a section H2 on the Labs page. --}}
      <h3 class="lab-card__title">{{ $name }}</h3>
      @if ($summary !== '')
        <p class="work-blurb">{{ $summary }}</p>
      @endif
      @if ($stack !== [])
        <ul class="pill-row lab-card__stack" aria-label="{{ esc_attr__('Stack', 'sage') }}">
          @foreach ($stack as $tool)
            <li class="pill">{!! \App\mh_svg_icon($tool, 14) !!} {{ $tool }}</li>
          @endforeach
        </ul>
      @endif
      @if ($testing !== '')
        <div class="lab-card__testing">
          <p class="lab-card__label">{{ __('What I’m testing', 'sage') }}</p>
          <p>{{ $testing }}</p>
        </div>
      @endif
      @if ($demo !== '' || $repo !== '' || $journal !== '')
        <div class="work-actions">
          @if ($demo !== '')
            <a class="shop-link" href="{{ esc_url($demo) }}" rel="noopener noreferrer" target="_blank" data-track="demo_view" data-track-category="lab_card" data-theme="{{ esc_attr(str_replace('-', '_', sanitize_title($name))) }}">
              {{ __('Live demo', 'sage') }}<span class="visually-hidden">{{ sprintf(__(' for %s (opens in a new window)', 'sage'), $name) }}</span>
              <span class="shop-link__icon" aria-hidden="true">&#8599;</span>
            </a>
          @endif
          @if ($repo !== '')
            <a class="shop-link" href="{{ esc_url($repo) }}" rel="noopener noreferrer" target="_blank" data-track="social_or_repo_click" data-track-category="lab_card" data-platform="github">
              {{ __('GitHub', 'sage') }}<span class="visually-hidden">{{ sprintf(__(' repo for %s (opens in a new window)', 'sage'), $name) }}</span>
              <span class="shop-link__icon" aria-hidden="true">&#8599;</span>
            </a>
          @endif
          @if ($journal !== '')
            <a class="shop-link shop-link--forward" href="{{ esc_url($journal) }}">
              {{ __('Dev log', 'sage') }}<span class="visually-hidden">{{ sprintf(__(': %s', 'sage'), $name) }}</span>
              <span class="shop-link__icon" aria-hidden="true">&rarr;</span>
            </a>
          @endif
        </div>
      @endif
    </div>
  </article>
@endif
