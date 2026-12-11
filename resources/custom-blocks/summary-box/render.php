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
// The variables go on the inner elements: WordPress strips oklch() from the wrapper's style.
$mh_style = '';
foreach ($mh_vars as $mh_var => $mh_key) {
    // Hex from the picker, or a theme palette value such as oklch(70% .19 22).
    $mh_color = trim((string) ($attributes[$mh_key] ?? ''));
    if (preg_match('/^(#[0-9a-f]{3,8}|(rgba?|hsla?|oklch)\([0-9a-z.,%\/ -]+\))$/i', $mh_color)) {
        $mh_style .= $mh_var.':'.$mh_color.';';
    }
}

$mh_extra = ['class' => empty($attributes['dividers']) ? '' : 'has-dividers'];
if (! empty($attributes['anchor'])) {
    $mh_extra['id'] = (string) $attributes['anchor'];
}
$mh_title = (string) ($attributes['title'] ?? '');
?>
<div <?php echo get_block_wrapper_attributes($mh_extra); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by core.?>>
    <?php if ($mh_title !== '') { ?>
        <div class="mh-summary__head" style="<?php echo esc_attr($mh_style); ?>">
            <?php if (! empty($attributes['showIcon'])) { ?>
                <span class="mh-summary__icon" aria-hidden="true"></span>
            <?php } ?>
            <p class="mh-summary__title"><?php echo esc_html(wp_strip_all_tags($mh_title)); ?></p>
        </div>
    <?php } ?>
    <div class="mh-summary__body" style="<?php echo esc_attr($mh_style); ?>">
        <?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendered inner blocks.?>
    </div>
</div>
