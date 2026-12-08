<!doctype html>
<html @php(language_attributes())>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- data-no-optimize / data-no-defer / data-cfasync: the cache plugin's JS delay would hold this until the first tap or scroll, and the page would show in light first, then flip to dark. --}}
    <script data-no-optimize="1" data-no-defer="1" data-cfasync="false">(function(){var d=document.documentElement;try{if(localStorage.getItem('mh-theme')==='light'){d.classList.remove('mh-dark');}else{d.classList.add('mh-dark');}}catch(e){d.classList.add('mh-dark');}})();</script>
    {{-- 3.65.0: start the main stylesheet download before wp_head prints ~45 KB of inline block and global styles.
         The <link rel="stylesheet"> from @vite below keeps its place in the cascade; this only moves the fetch earlier. --}}
    @unless (\Illuminate\Support\Facades\Vite::isRunningHot())
      <link rel="preload" as="style" href="{{ esc_url(\Illuminate\Support\Facades\Vite::asset('resources/css/app.css')) }}" fetchpriority="high">
      {{-- The two latin font files every page paints with first (headings, body). --}}
      <link rel="preload" as="font" type="font/woff2" href="{{ esc_url(\Illuminate\Support\Facades\Vite::asset('resources/fonts/inter/inter-latin-wght-normal.woff2')) }}" crossorigin>
      <link rel="preload" as="font" type="font/woff2" href="{{ esc_url(\Illuminate\Support\Facades\Vite::asset('resources/fonts/ibm-plex/ibm-plex-sans-latin-wght-normal.woff2')) }}" crossorigin>
    @endunless
    @php(do_action('get_header'))
    @php(wp_head())
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @php(do_action('mh_head_end'))
    {{-- Scroll reveals start hidden; without JS nothing would ever show them. --}}
    <noscript><style>[data-reveal]{opacity:1!important;transform:none!important}</style></noscript>
  </head>
  <body @php(body_class())>
    @php(wp_body_open())
    <div id="app">
      <a class="skip-link" href="#main">{{ __('Skip to main content', 'sage') }}</a>
      @include('sections.header')
      <main id="main" class="main" tabindex="-1">
        @yield('content')
      </main>
      @include('sections.footer')
    </div>
    @include('partials.consent-banner')
    @php(do_action('get_footer'))
    @php(wp_footer())
  </body>
</html>
