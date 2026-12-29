{{-- matthummel/resume: the resume timeline. Roles come from the saved resume rows (App\mh_code_page_resume). --}}
@php
  $jobs = \App\mh_code_page_resume();
  $linkedin = ! empty($attributes['showLinkedIn']) ? \App\LinkedIn::profileUrl() : '';
@endphp
<div class="{{ trim('mh-data mh-resume '.($attributes['className'] ?? '')) }}" itemscope itemtype="https://schema.org/Person">
  <meta itemprop="name" content="Matt Hummel">
  <meta itemprop="jobTitle" content="Full-Stack Developer and WordPress Specialist">
  @if ($linkedin !== '')
    <div class="code-resume-links">
      <a class="btn" href="{{ esc_url($linkedin) }}" rel="noopener" target="_blank">
        {!! \App\mh_svg_icon('linkedin', 16) !!} {{ __('LinkedIn', 'sage') }}
        <span class="visually-hidden"> {{ __('(opens in a new window)', 'sage') }}</span>
      </a>
    </div>
  @endif

  <ol class="resume-timeline">
    @foreach ($jobs as $job)
      @php
        // 3.64.0: one chip on the rail (the year the role ended, or "Now"), and the full
        // range as a readable line in the card. The old start chip sat at the bottom of
        // the card, so a role read "Jul 2026 … Mar 2025" with the card in between.
        $when = \App\mh_resume_period((string) ($job['period'] ?? ''));
        $current = $when['current'];
        $chip = $current ? __('Now', 'sage') : ($when['end'] ? $when['end']->format('Y') : '');
      @endphp
      <li class="resume-item{{ $current ? ' is-current' : '' }}">
        <div class="resume-when" aria-hidden="true">
          @if ($chip !== '')
            <span class="resume-cal resume-cal--end"><span class="resume-cal__y">{{ $chip }}</span></span>
          @endif
        </div>
        <article class="resume-card{{ $current ? ' is-current' : '' }}" itemscope itemtype="https://schema.org/OrganizationRole">
          <header class="resume-head">
            <div class="resume-who">
              @if ($current)
                <p class="resume-now">{{ __('Current', 'sage') }}</p>
              @endif
              <h3 itemprop="roleName">{{ $job['role'] }}</h3>
              @if (($job['org'] ?? '') !== '')
                <p class="resume-org">
                  {!! \App\mh_svg_icon('briefcase', 15) !!}
                  @if (! empty($job['url']))
                    <a href="{{ esc_url($job['url']) }}" rel="noopener" target="_blank" itemprop="worksFor">{{ $job['org'] }}<span class="visually-hidden"> {{ __('(opens in a new window)', 'sage') }}</span></a>
                  @else
                    <span itemprop="worksFor">{{ $job['org'] }}</span>
                  @endif
                </p>
              @endif
            </div>
            @if (($job['type'] ?? '') !== '')
              <p class="resume-tags"><span class="resume-tag">{{ $job['type'] }}</span></p>
            @endif
          </header>
          @if ($when['parsed'])
            <p class="resume-dates">
              <time itemprop="startDate" datetime="{{ $when['start']->format($when['start_has_month'] ? 'Y-m' : 'Y') }}">{{ $when['start_has_month'] ? date_i18n('M Y', $when['start']->getTimestamp()) : $when['start']->format('Y') }}</time>
              @if ($when['end'] || $current)
                <span aria-hidden="true">–</span><span class="visually-hidden">{{ __('to', 'sage') }}</span>
              @endif
              @if ($when['end'])
                <time itemprop="endDate" datetime="{{ $when['end']->format($when['end_has_month'] ? 'Y-m' : 'Y') }}">{{ $when['end_has_month'] ? date_i18n('M Y', $when['end']->getTimestamp()) : $when['end']->format('Y') }}</time>
              @elseif ($current)
                {{ __('present', 'sage') }}
              @endif
              @if ($when['duration'] !== '')
                <span class="resume-dates__len"><span aria-hidden="true">·</span> {{ $when['duration'] }}</span>
              @endif
            </p>
          @elseif ($when['raw'] !== '')
            {{-- Free text the parser couldn't read (e.g. "2019-2021"): show it as saved. --}}
            <p class="resume-dates">{{ $when['raw'] }}</p>
          @endif
          @if (! empty($job['bullets']))
            {{-- The two newest roles stay open; older ones collapse. The text stays in the HTML. --}}
            @if ($loop->index >= 2)
              <details class="resume-more">
                <summary>{{ __('What I did', 'sage') }}<span class="visually-hidden">: {{ $job['role'] }}</span></summary>
            @endif
            <ul class="resume-points">
              @foreach ($job['bullets'] as $b)
                <li>{{ $b }}</li>
              @endforeach
            </ul>
            @if ($loop->index >= 2)
              </details>
            @endif
          @endif
        </article>
      </li>
    @endforeach
  </ol>
</div>
