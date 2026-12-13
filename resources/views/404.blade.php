@extends('layouts.app')

@section('content')
  @component('partials.page-hero', ['tag' => 'section', 'extra' => 'error-404'])
    <p class="eyebrow">{{ __('404', 'sage') }}</p>
    <h1 class="display-title is-hero">{{ __('That page is not here', 'sage') }}</h1>
    <p class="lead">{{ __('It may have moved. Search, go home, or pick a door.', 'sage') }}</p>
    <div class="search-wrap">{!! get_search_form(false) !!}</div>
    <ul class="elsewhere error-links">
      <li><a href="{{ home_url('/') }}">{{ __('Home', 'sage') }}</a></li>
      <li><a href="{{ esc_url(\App\mh_work_listing_url()) }}">{{ __('Work', 'sage') }}</a></li>
      <li><a href="{{ home_url('/about/#code') }}">{{ __('Code', 'sage') }}</a></li>
      <li><a href="{{ get_permalink(get_option('page_for_posts')) ?: home_url('/blog/') }}">{{ __('Journal', 'sage') }}</a></li>
      <li><a href="{{ home_url('/contact/') }}">{{ __('Say hello', 'sage') }}</a></li>
      @if (function_exists('wp_is_random_content_redirect_enabled') && wp_is_random_content_redirect_enabled())
        {{-- Core 7.2+ only, and only while the wp_enable_random_content_redirect filter leaves it on. --}}
        <li><a href="{{ home_url('/?random') }}" rel="nofollow" data-track="random_post_click" data-track-category="error_404">{{ __('Surprise me', 'sage') }}</a></li>
      @endif
    </ul>
  @endcomponent
@endsection
