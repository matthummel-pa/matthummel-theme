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

// Optional: build the list from the post's headings, with the same ids the post template gives them.
$mh_headings = [];
$mh_post = get_post();
if (! empty($attributes['autoHeadings']) && $mh_post) {
    $mh_levels = empty($attributes['includeSubheadings']) ? [2] : [2, 3];

    // Headings typed inside an automatic box aren't printed, so empty those boxes before scanning.
    $mh_strip = static function (array $blocks) use (&$mh_strip): array {
        return array_map(static function (array $found) use (&$mh_strip): array {
            if ($found['blockName'] === 'matthummel/summary-box' && ! empty($found['attrs']['autoHeadings'])) {
                return array_merge($found, ['innerBlocks' => [], 'innerContent' => [], 'innerHTML' => '']);
            }
            $found['innerBlocks'] = $mh_strip($found['innerBlocks']);

            return $found;
        }, $blocks);
    };
    [, $mh_toc] = \App\mh_content_with_toc(serialize_blocks($mh_strip(parse_blocks($mh_post->post_content))));

    foreach ($mh_toc as $mh_item) {
        // A written "At a glance" heading shouldn't list itself.
        if (in_array($mh_item['level'], $mh_levels, true) && strcasecmp($mh_item['text'], 'At a glance') !== 0) {
            $mh_headings[] = $mh_item;
        }
    }
}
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
        <?php if ($mh_headings) { ?>
            <ul class="mh-summary__toc">
                <?php foreach ($mh_headings as $mh_item) { ?>
                    <li class="is-level-<?php echo (int) $mh_item['level']; ?>"><a href="#<?php echo esc_attr($mh_item['id']); ?>"><?php echo esc_html($mh_item['text']); ?></a></li>
                <?php } ?>
            </ul>
        <?php } else { ?>
            <?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendered inner blocks.?>
        <?php } ?>
    </div>
</div>
