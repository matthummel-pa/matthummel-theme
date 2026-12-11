<?php
/**
 * Summary box: front end.
 *
 * @var array<string, mixed> $attributes Block settings.
 * @var string $content Rendered inner blocks.
 */
if (! defined('ABSPATH')) {
    exit;
}

$mh_vars = [
    '--mh-sum-head' => 'headerColor',
    '--mh-sum-title' => 'titleColor',
    '--mh-sum-accent' => 'accentColor',
];
$mh_style = '';
foreach ($mh_vars as $mh_var => $mh_key) {
    $mh_color = sanitize_hex_color((string) ($attributes[$mh_key] ?? ''));
    if ($mh_color) {
        $mh_style .= $mh_var.':'.$mh_color.';';
    }
}

$mh_extra = ['class' => empty($attributes['dividers']) ? '' : 'has-dividers'];
if ($mh_style !== '') {
    $mh_extra['style'] = $mh_style;
}
$mh_title = (string) ($attributes['title'] ?? '');
?>
<div <?php echo get_block_wrapper_attributes($mh_extra); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by core.?>>
    <?php if ($mh_title !== '') { ?>
        <div class="mh-summary__head">
            <?php if (! empty($attributes['showIcon'])) { ?>
                <span class="mh-summary__icon" aria-hidden="true"></span>
            <?php } ?>
            <p class="mh-summary__title"><?php echo esc_html(wp_strip_all_tags($mh_title)); ?></p>
        </div>
    <?php } ?>
    <div class="mh-summary__body">
        <?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendered inner blocks.?>
    </div>
</div>
