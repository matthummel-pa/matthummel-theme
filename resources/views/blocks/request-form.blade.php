{{--
  matthummel/request-form: ask for a change or fix on an existing site, handled in app/request.php.
  Only the button and the two messages are block settings. The fields and where the request goes are not.
--}}
@php
  $text = static fn (string $key, string $default): string => sanitize_text_field((string) ($attributes[$key] ?? '')) ?: $default;
  $status = isset($_GET['request_status']) ? sanitize_key(wp_unslash($_GET['request_status'])) : '';
  // Only refill the form right after a failed send, not for whoever loads the page next.
  $draft = in_array($status, ['error', 'failed'], true) ? \App\mh_request_draft() : ['values' => [], 'errors' => []];
  $limits = \App\mh_request_limits();
  $values = $draft['values'];
  $invalid = $status === 'error' ? $draft['errors'] : [];
  $choices = \App\mh_request_choices();
  $errorTexts = [
    'name' => __('Enter your name.', 'sage'),
    'email' => __('Enter your email so I can reply.', 'sage'),
    'site' => __('Enter the address of the site you want changed.', 'sage'),
    'kind' => __('Choose what you need.', 'sage'),
    'details' => __('Tell me what is happening.', 'sage'),
  ];
@endphp
<div class="{{ trim('mh-request-form contact-form-panel '.($attributes['className'] ?? '')) }}">
  @if ($status === 'error')
    <p class="form-error" id="request-status" role="alert" tabindex="-1">{{ $text('errorMessage', __('Please check the fields marked below.', 'sage')) }}</p>
  @elseif ($status === 'failed')
    <p class="form-error" id="request-status" role="alert" tabindex="-1">
      {{ $text('failedMessage', __('That didn\'t send. Please try again.', 'sage')) }}
      <a href="{{ esc_url(home_url('/contact/')) }}">{{ __('Or use the contact page.', 'sage') }}</a>
    </p>
  @endif

  <form class="contact-form" id="request-form" method="post" action="{{ esc_url(get_permalink() ?: home_url('/request/')) }}" novalidate>
    @php(wp_nonce_field('mh_request', 'mh_request_nonce'))
    <input type="hidden" name="action" value="mh_request">
    <input type="hidden" name="mh_return" value="{{ esc_url(get_permalink() ?: home_url('/request/')) }}">
    <p class="hp visually-hidden">
      <label for="rq-company">{{ __('Company (leave empty)', 'sage') }}</label>
      <input id="rq-company" type="text" name="mh_hp" value="" tabindex="-1" autocomplete="off">
    </p>

    <div class="contact-form__row">
      <div class="field">
        <label for="rq-name">{{ __('Name', 'sage') }} <span class="field-req" aria-hidden="true">*</span></label>
        <input id="rq-name" type="text" name="mh_name" maxlength="{{ (int) $limits['name'] }}" autocomplete="name" required value="{{ $values['name'] ?? '' }}"@if (in_array('name', $invalid, true)) aria-invalid="true" aria-describedby="rq-name-error"@endif>
        @if (in_array('name', $invalid, true))
          <p class="field-error" id="rq-name-error">{{ $errorTexts['name'] }}</p>
        @endif
      </div>
      <div class="field">
        <label for="rq-email">{{ __('Email', 'sage') }} <span class="field-req" aria-hidden="true">*</span></label>
        <input id="rq-email" type="email" name="mh_email" maxlength="{{ (int) $limits['email'] }}" autocomplete="email" inputmode="email" required value="{{ $values['email'] ?? '' }}" aria-describedby="rq-email-hint{{ in_array('email', $invalid, true) ? ' rq-email-error' : '' }}"@if (in_array('email', $invalid, true)) aria-invalid="true"@endif>
        <p class="field-hint" id="rq-email-hint">{{ __('I only use this to reply. No newsletter.', 'sage') }}</p>
        @if (in_array('email', $invalid, true))
          <p class="field-error" id="rq-email-error">{{ $errorTexts['email'] }}</p>
        @endif
      </div>
    </div>

    <div class="field">
      <label for="rq-site">{{ __('Website address', 'sage') }} <span class="field-req" aria-hidden="true">*</span></label>
      <input id="rq-site" type="url" name="mh_site" maxlength="{{ (int) $limits['site'] }}" autocomplete="url" inputmode="url" required value="{{ $values['site'] ?? '' }}" aria-describedby="rq-site-hint{{ in_array('site', $invalid, true) ? ' rq-site-error' : '' }}"@if (in_array('site', $invalid, true)) aria-invalid="true"@endif>
      <p class="field-hint" id="rq-site-hint">{{ __('The site you want changed.', 'sage') }}</p>
      @if (in_array('site', $invalid, true))
        <p class="field-error" id="rq-site-error">{{ $errorTexts['site'] }}</p>
      @endif
    </div>

    <div class="field">
      <label for="rq-kind">{{ __('What do you need?', 'sage') }} <span class="field-req" aria-hidden="true">*</span></label>
      <select id="rq-kind" name="mh_kind" required @if (in_array('kind', $invalid, true)) aria-invalid="true" aria-describedby="rq-kind-error"@endif>
        <option value="">{{ __('Choose one', 'sage') }}</option>
        @foreach ($choices['kind'] as $value => $label)
          <option value="{{ $value }}" @selected(($values['kind'] ?? '') === $value)>{{ $label }}</option>
        @endforeach
      </select>
      @if (in_array('kind', $invalid, true))
        <p class="field-error" id="rq-kind-error">{{ $errorTexts['kind'] }}</p>
      @endif
    </div>

    <div class="field">
      <label for="rq-details">{{ __('What\'s happening, and what should happen?', 'sage') }} <span class="field-req" aria-hidden="true">*</span></label>
      <textarea id="rq-details" name="mh_details" maxlength="{{ (int) $limits['details'] }}" rows="7" required aria-describedby="rq-details-hint{{ in_array('details', $invalid, true) ? ' rq-details-error' : '' }}"@if (in_array('details', $invalid, true)) aria-invalid="true"@endif>{{ $values['details'] ?? '' }}</textarea>
      <p class="field-hint" id="rq-details-hint">{{ __('Say which page. Please don\'t send passwords here.', 'sage') }}</p>
      @if (in_array('details', $invalid, true))
        <p class="field-error" id="rq-details-error">{{ $errorTexts['details'] }}</p>
      @endif
    </div>

    <div class="contact-form__row">
      <div class="field">
        <label for="rq-when">{{ __('When do you need it?', 'sage') }} <span class="field-opt">{{ __('(optional)', 'sage') }}</span></label>
        <select id="rq-when" name="mh_when">
          <option value="">{{ __('Choose one', 'sage') }}</option>
          @foreach ($choices['when'] as $value => $label)
            <option value="{{ $value }}" @selected(($values['when'] ?? '') === $value)>{{ $label }}</option>
          @endforeach
        </select>
      </div>
      <div class="field">
        <label for="rq-worked">{{ __('Have we worked together before?', 'sage') }} <span class="field-opt">{{ __('(optional)', 'sage') }}</span></label>
        <select id="rq-worked" name="mh_worked">
          <option value="">{{ __('Choose one', 'sage') }}</option>
          @foreach ($choices['worked'] as $value => $label)
            <option value="{{ $value }}" @selected(($values['worked'] ?? '') === $value)>{{ $label }}</option>
          @endforeach
        </select>
      </div>
    </div>

    <div class="contact-form__actions">
      <button class="btn" type="submit">
        {!! \App\mh_svg_icon('mail', 16) !!}
        {{ $text('submitLabel', __('Send request', 'sage')) }}
      </button>
      <p class="field-hint">{{ \App\mh_reply_sla() }}</p>
    </div>
  </form>
</div>
