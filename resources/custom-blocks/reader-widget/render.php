<?php

/**
 * Reader widget: front end and editor preview. Markup lives in app/reader.php so the
 * "show on all posts" setting prints the same thing.
 *
 * @var array<string, mixed> $attributes Block settings.
 * @var WP_Block $block Block instance.
 */
if (! defined('ABSPATH')) {
    exit;
}

if (is_feed()) {
    return;
}

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- the helper escapes every value where it builds the markup.
echo App\mh_reader_widget_html(
    (int) ($block->context['postId'] ?? get_the_ID()),
    $attributes,
    get_block_wrapper_attributes(['class' => 'mh-reader'])
);
// phpcs:enable WordPress.Security.EscapeOutput.OutputNotEscaped
