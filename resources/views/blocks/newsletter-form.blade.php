{{--
  matthummel/newsletter-form: the Mailchimp form that used to be pasted in as Custom HTML.
  The .mhmc styles and the submit script come from the footer widget (docs/MAILCHIMP.md). Without
  JavaScript the form posts straight to Mailchimp, which can't read the tag choices, so portfolio.css
  hides them (mhmc__needs-js). Tag numbers are Mailchimp tag IDs.
--}}
@php
  $uid = wp_unique_id('mhmc-');
  $isProfile = ($attributes['form'] ?? 'email') === 'profile';
  $button = trim((string) ($attributes['buttonLabel'] ?? '')) ?: __('Join the list', 'sage');
  $note = trim((string) ($attributes['note'] ?? ''));
  $action = 'https://matthummel.us21.list-manage.com/subscribe/post?u=de62b5a583735fa0cca91474c&id=922cd65ed4&f_id=00ca9ee6f0';
  $roles = [
    '3017691' => __('Shop or small business owner', 'sage'),
    '3017692' => __('Agency', 'sage'),
    '3017693' => __('Developer or learner', 'sage'),
    '' => __('Something else', 'sage'),
  ];
  $interests = [
    ['mhmc_int_release', '3017698', __('WordPress release notes', 'sage')],
    ['mhmc_int_journal', '3017699', __('New Journal posts', 'sage')],
    ['mhmc_int_cc', '3017694', __('Cobble & Candle', 'sage')],
    ['mhmc_int_wr', '3017695', __('WalkRidge', 'sage')],
    ['mhmc_int_ac', '3017696', __('Acreline', 'sage')],
    ['mhmc_int_toc', '3017697', __('TOCguide', 'sage')],
  ];
@endphp
<div class="{{ trim('mhmc mhmc--card '.($attributes['className'] ?? '')) }}">
  <form class="mhmc__form" action="{{ esc_url($action) }}" method="post">
    @if ($isProfile)
      <div class="mhmc__grid">
        <div>
          <label for="{{ $uid }}-fname">{{ __('First name', 'sage') }}<span class="mhmc__opt">{{ __('optional', 'sage') }}</span></label>
          <input type="text" id="{{ $uid }}-fname" name="FNAME" autocomplete="given-name">
        </div>
        <div>
          <label for="{{ $uid }}-email">{{ __('Email address', 'sage') }}</label>
          <input type="email" id="{{ $uid }}-email" name="EMAIL" required autocomplete="email" placeholder="you@example.com">
        </div>
        <div>
          <label for="{{ $uid }}-company">{{ __('Company', 'sage') }}<span class="mhmc__opt">{{ __('optional', 'sage') }}</span></label>
          <input type="text" id="{{ $uid }}-company" name="COMPANY" autocomplete="organization">
        </div>
        <div>
          <label for="{{ $uid }}-site">{{ __('Website', 'sage') }}<span class="mhmc__opt">{{ __('optional', 'sage') }}</span></label>
          <input type="url" id="{{ $uid }}-site" name="WEBSITE" autocomplete="url" placeholder="https://">
        </div>
        <fieldset class="mhmc__full mhmc__needs-js">
          <legend>{{ __('I am a', 'sage') }}<span class="mhmc__opt">{{ __('pick one', 'sage') }}</span></legend>
          <div class="mhmc__choices">
            @foreach ($roles as $tag => $label)
              <label class="mhmc__choice"><input type="radio" name="mhmc_role" @if ((string) $tag !== '') data-tag="{{ $tag }}" @endif><span>{{ $label }}</span></label>
            @endforeach
          </div>
        </fieldset>
        <fieldset class="mhmc__full mhmc__needs-js">
          <legend>{{ __('I would like to hear about', 'sage') }}<span class="mhmc__opt">{{ __('pick any', 'sage') }}</span></legend>
          <div class="mhmc__choices">
            @foreach ($interests as [$name, $tag, $label])
              <label class="mhmc__choice"><input type="checkbox" name="{{ $name }}" data-tag="{{ $tag }}"><span>{{ $label }}</span></label>
            @endforeach
          </div>
        </fieldset>
        <div class="mhmc__full">
          <label for="{{ $uid }}-working">{{ __('What are you working on?', 'sage') }}<span class="mhmc__opt">{{ __('optional', 'sage') }}</span></label>
          <textarea id="{{ $uid }}-working" name="WORKING" rows="3" maxlength="255"></textarea>
        </div>
        <div class="mhmc__full">
          <button class="mhmc__btn" type="submit">{{ $button }}</button>
        </div>
      </div>
    @else
      <label for="{{ $uid }}-email">{{ __('Email address', 'sage') }}</label>
      <div class="mhmc__row">
        <input type="email" id="{{ $uid }}-email" name="EMAIL" required autocomplete="email" placeholder="you@example.com">
        <button class="mhmc__btn" type="submit">{{ $button }}</button>
      </div>
    @endif
    <input type="hidden" name="tags" value="3017701">
    <div class="mhmc__hp" aria-hidden="true" style="position:absolute;left:-5000px"><input type="text" name="b_de62b5a583735fa0cca91474c_922cd65ed4" tabindex="-1" value=""></div>
    @if ($note !== '')
      <p class="mhmc__fine">{{ $note }}</p>
    @endif
    @if (! $isProfile && ! empty($attributes['showProfileLink']))
      <p class="mhmc__fine">{{ __('Want to tell me more about you and your site?', 'sage') }} <a href="{{ esc_url(home_url('/newsletter-profile/')) }}">{{ __('Add a few details', 'sage') }}</a>.</p>
    @endif
  </form>
</div>
