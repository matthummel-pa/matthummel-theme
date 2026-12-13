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

echo App\mh_reader_widget_html( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped where it is built.
    (int) ($block->context['postId'] ?? get_the_ID()),
    $attributes,
    get_block_wrapper_attributes(['class' => 'mh-reader'])
);
