{{--
  "Your download has started" dialog for free download links (Acreline Free, TOCguide).
  Print it once on a page that has a link built with \App\mh_download_dialog_attrs(). The link itself still downloads
  the zip with JS off; resources/js/download-dialog.js opens this native <dialog> on click and fills in the product.
  The newsletter signup is optional, off until the visitor ticks the box, and never blocks the download.
--}}
@php
  $newsletter = \App\mh_newsletter_form();
@endphp
<dialog class="mh-dl" id="mh-download-dialog" aria-labelledby="mh-dl-title" data-download-dialog-root>
  <div class="mh-dl__body">
    <button type="button" class="mh-dl__x" data-dl-close>
      <span aria-hidden="true">&times;</span>
      <span class="visually-hidden">{{ __('Close', 'sage') }}</span>
    </button>

    <p class="mh-dl__eyebrow">{{ __('Free download', 'sage') }}</p>
    <h2 id="mh-dl-title" class="mh-dl__title" tabindex="-1">
      {!! wp_kses_post(sprintf(esc_html__('%s is downloading', 'sage'), '<span data-dl-name>'.esc_html__('Your file', 'sage').'</span>')) !!}
    </h2>
    <p class="mh-dl__lede">
      {!! wp_kses_post(sprintf(esc_html__('Your browser is saving %s. Check your Downloads folder.', 'sage'), '<strong data-dl-file>'.esc_html__('the zip', 'sage').'</strong>')) !!}
      {{ __('Nothing happened?', 'sage') }}
      <a href="#" data-dl-again>{{ __('Download it again', 'sage') }}</a>.
    </p>

    <h3 class="mh-dl__subtitle">{{ __('Next: install it', 'sage') }}</h3>
    <ol class="mh-dl__steps" data-dl-steps="theme">
      <li>{!! wp_kses_post(sprintf(esc_html__('In WordPress, go to %s.', 'sage'), '<strong>'.esc_html__('Appearance → Themes → Add New Theme', 'sage').'</strong>')) !!}</li>
      <li>{!! wp_kses_post(sprintf(esc_html__('Choose %1$s and pick %2$s. Don’t unzip it first.', 'sage'), '<strong>'.esc_html__('Upload Theme', 'sage').'</strong>', '<span data-dl-file>'.esc_html__('the zip', 'sage').'</span>')) !!}</li>
      <li>{!! wp_kses_post(sprintf(esc_html__('Click %1$s, then %2$s. The setup wizard takes it from there.', 'sage'), '<strong>'.esc_html__('Install Now', 'sage').'</strong>', '<strong>'.esc_html__('Activate', 'sage').'</strong>')) !!}</li>
    </ol>
    <ol class="mh-dl__steps" data-dl-steps="plugin" hidden>
      <li>{!! wp_kses_post(sprintf(esc_html__('In WordPress, go to %s.', 'sage'), '<strong>'.esc_html__('Plugins → Add New Plugin', 'sage').'</strong>')) !!}</li>
      <li>{!! wp_kses_post(sprintf(esc_html__('Choose %1$s and pick %2$s. Don’t unzip it first.', 'sage'), '<strong>'.esc_html__('Upload Plugin', 'sage').'</strong>', '<span data-dl-file>'.esc_html__('the zip', 'sage').'</span>')) !!}</li>
      <li>{!! wp_kses_post(sprintf(esc_html__('Click %1$s, then %2$s.', 'sage'), '<strong>'.esc_html__('Install Now', 'sage').'</strong>', '<strong>'.esc_html__('Activate', 'sage').'</strong>')) !!}</li>
    </ol>
    <p class="mh-dl__note">
      {{ __('Upload refused because the file is too big? Some hosts cap uploads at 2 MB.', 'sage') }}
      <span data-dl-installer hidden><a href="#" data-dl-installer-link>{{ __('Use the small installer plugin instead', 'sage') }}</a>, {{ __('or ask your host to raise the limit.', 'sage') }}</span>
      <span data-dl-no-installer>{{ __('Ask your host to raise the limit, or', 'sage') }} <a href="{{ esc_url(home_url('/contact/')) }}">{{ __('send me a note', 'sage') }}</a> {{ __('and I’ll help.', 'sage') }}</span>
    </p>

    @if ($newsletter !== null)
      <form class="mh-dl__news" data-dl-news
        action="{{ esc_url('https://'.$newsletter['host'].'/subscribe/post?u='.$newsletter['u'].'&id='.$newsletter['id'].'&f_id='.$newsletter['f_id']) }}"
        method="post"
        data-host="{{ esc_attr($newsletter['host']) }}"
        data-u="{{ esc_attr($newsletter['u']) }}"
        data-id="{{ esc_attr($newsletter['id']) }}"
        data-fid="{{ esc_attr($newsletter['f_id']) }}">
        <div class="mh-dl__opt">
          <input type="checkbox" id="mh-dl-opt" data-dl-opt aria-controls="mh-dl-fields" aria-expanded="false">
          <label for="mh-dl-opt">
            {!! wp_kses_post(sprintf(esc_html__('Email me setup tips and updates for %s', 'sage'), '<span data-dl-name>'.esc_html__('this download', 'sage').'</span>')) !!}
            <span class="mh-dl__optional">{{ __('(optional)', 'sage') }}</span>
          </label>
        </div>
        <div class="mh-dl__fields" id="mh-dl-fields" data-dl-fields hidden>
          <label for="mh-dl-email">{{ __('Email address', 'sage') }}</label>
          <div class="mh-dl__row">
            <input type="email" id="mh-dl-email" name="EMAIL" autocomplete="email" required spellcheck="false">
            <button type="submit" class="btn">{{ __('Send me tips', 'sage') }}</button>
          </div>
          <input type="hidden" name="tags" value="" data-dl-tag>
          {{-- Mailchimp's bot trap: people never see or fill this field. --}}
          <div class="mh-dl__hp" aria-hidden="true">
            <input type="text" name="{{ esc_attr('b_'.$newsletter['u'].'_'.$newsletter['id']) }}" tabindex="-1" value="" autocomplete="off">
          </div>
          <p class="mh-dl__fine">
            {{ __('One or two notes a month. Sent with Mailchimp. Unsubscribe from any email.', 'sage') }}
            <a href="{{ esc_url(home_url('/privacy/')) }}">{{ __('Privacy', 'sage') }}</a>
          </p>
        </div>
        <p class="mh-dl__msg" role="status" data-dl-msg></p>
      </form>
    @endif

    <div class="mh-dl__actions">
      <button type="button" class="btn btn-outline" data-dl-close>{{ __('Done', 'sage') }}</button>
    </div>
  </div>
</dialog>
