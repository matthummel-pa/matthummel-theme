<?php

/**
 * Product guides on the site, synced from a public GitHub docs repository.
 *
 * GitHub is the only place the guides are written. An hourly WP-Cron job
 * compares file hashes and updates the matching child pages of Support, so
 * edits made to these pages in WordPress are overwritten.
 *
 * Manual run: wp mh docs-sync [--force]
 */

namespace App;

use League\CommonMark\Event\DocumentParsedEvent;
use League\CommonMark\Extension\CommonMark\Node\Inline\Image;
use League\CommonMark\Extension\CommonMark\Node\Inline\Link;
use League\CommonMark\Extension\HeadingPermalink\HeadingPermalinkExtension;
use League\CommonMark\GithubFlavoredMarkdownConverter;

defined('ABSPATH') || exit;

const MH_DOCS_HOOK = 'mh_docs_sync';

/** Bump to re-render every page after changing how Markdown is converted. */
const MH_DOCS_RENDERER = '4';

/**
 * Docs repositories to publish, keyed by catalog product slug.
 *
 * Without 'files', the repository is docs only: every top-level guide is
 * published and README.md is the product page. With 'files', only those paths
 * (plus every guide in 'dirs') are published, so internal notes stay out.
 *
 * @return array<string, array{repo: string, branch: string, slug: string, title: string, files?: list<string>, dirs?: list<string>, exclude?: list<string>}>
 */
function mh_docs_sources(): array
{
    $acreline = array_map(fn (string $name): string => "docs/marketplace/{$name}.html", [
        'buyer-guide', 'customizer', 'listings', 'branding', 'child-theme',
        'translation', 'compliance', 'faq', 'support', 'credits',
    ]);

    return (array) apply_filters('mh/docs_sources', [
        'cobbleandcandle' => [
            'repo' => 'matthummel-pa/wp-cobbleandcandle-docs',
            'branch' => 'main',
            'slug' => 'cobble-and-candle',
            'title' => 'Cobble & Candle',
            'exclude' => ['developers.md'],
        ],
        'acreline' => [
            'repo' => 'matthummel-pa/wp-acreline',
            'branch' => 'main',
            'slug' => 'acreline',
            'title' => 'Acreline',
            'files' => $acreline,
        ],
        'walkridge' => [
            'repo' => 'matthummel-pa/wp-walkridge',
            'branch' => 'main',
            'slug' => 'walkridge',
            'title' => 'WalkRidge',
            'files' => ['SUPPORT.md', 'docs/THEME-SETTINGS.md', 'docs/UPDATE-THEME.md', 'docs/BLOCKS.md'],
            'dirs' => ['docs/blocks'],
        ],
        'tocguide' => [
            'repo' => 'matthummel-pa/tocguide',
            'branch' => 'main',
            'slug' => 'tocguide',
            'title' => 'TOCguide',
            'files' => ['docs/documentation.html', 'docs/USER_SOP.md', 'docs/support.html', 'PRIVACY.md'],
        ],
    ]);
}

add_action('init', function (): void {
    if (! wp_next_scheduled(MH_DOCS_HOOK)) {
        wp_schedule_event(time() + MINUTE_IN_SECONDS, 'hourly', MH_DOCS_HOOK);
    }
});

add_action(MH_DOCS_HOOK, function (): void {
    mh_docs_sync();
});

// Saved image blocks have no width and height, so WordPress does not lazy-load them by itself.
add_filter('render_block_core/image', function (string $html): string {
    if (get_post_meta((int) get_the_ID(), '_mh_doc_source', true) === '') {
        return $html;
    }
    $tags = new \WP_HTML_Tag_Processor($html);
    if ($tags->next_tag(['tag_name' => 'img']) && $tags->get_attribute('loading') === null) {
        $tags->set_attribute('loading', 'lazy');
    }

    return $tags->get_updated_html();
});

add_action('switch_theme', function (): void {
    wp_clear_scheduled_hook(MH_DOCS_HOOK);
});

if (defined('WP_CLI') && WP_CLI) {
    \WP_CLI::add_command('mh docs-sync', function (array $args, array $assoc): void {
        foreach (mh_docs_sync(isset($assoc['force'])) as $line) {
            \WP_CLI::log($line);
        }
    });
}

/**
 * Sync every source. A source that cannot be read is left exactly as it is.
 *
 * @return list<string> One report line per source.
 */
function mh_docs_sync(bool $force = false): array
{
    require_once ABSPATH.'wp-admin/includes/class-wp-upgrader.php';
    if (! \WP_Upgrader::create_lock('mh_docs_sync', 15 * MINUTE_IN_SECONDS)) {
        return ['A sync is already running.'];
    }

    $report = [];
    try {
        foreach (mh_docs_sources() as $product => $source) {
            $line = $product.': '.mh_docs_sync_source((string) $product, $source, $force);
            $report[] = $line;
            // Cron discards the report, so log anything that went wrong.
            if (! preg_match('/^\S+: \d+ updated, 0 failed, \d+ guides$/', $line)) {
                // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- a cron failure is otherwise invisible.
                error_log('mh docs sync: '.$line);
            }
        }
    } finally {
        \WP_Upgrader::release_lock('mh_docs_sync');
    }

    return $report;
}

/**
 * GET a URL and return the body, or null on any failure.
 *
 * @param  array<string, string>  $headers
 */
function mh_docs_get(string $url, array $headers = []): ?string
{
    $response = wp_remote_get($url, ['timeout' => 15, 'headers' => $headers]);
    if (is_wp_error($response) || (int) wp_remote_retrieve_response_code($response) !== 200) {
        return null;
    }

    return wp_remote_retrieve_body($response);
}

/**
 * Every Markdown and HTML file in the repository with its blob hash. One API request.
 *
 * @return array<string, string>|null path => sha
 */
function mh_docs_tree(string $repo, string $branch): ?array
{
    $body = mh_docs_get("https://api.github.com/repos/{$repo}/git/trees/{$branch}?recursive=1", github_headers());
    $data = $body === null ? null : json_decode($body, true);
    if (! is_array($data) || ! empty($data['truncated']) || empty($data['tree'])) {
        return null;
    }

    $files = [];
    foreach ($data['tree'] as $item) {
        $path = (string) ($item['path'] ?? '');
        if (($item['type'] ?? '') === 'blob' && preg_match('~^[A-Za-z0-9_./-]+\.(md|html)$~', $path)) {
            $files[$path] = (string) ($item['sha'] ?? '');
        }
    }

    return $files;
}

/**
 * The files to publish, in reading order, each with its page slug.
 *
 * @param  array{files?: list<string>, dirs?: list<string>, exclude?: list<string>}  $source
 * @param  array<string, string>  $tree
 * @return array<string, string> path => slug
 */
function mh_docs_map(array $source, array $tree, string $readme): array
{
    $map = [];
    if (empty($source['files'])) {
        preg_match_all('/\]\(([A-Za-z0-9_-]+\.md)\)/', $readme, $matches);
        $top = array_filter(array_keys($tree), fn (string $path): bool => ! in_array($path, $source['exclude'] ?? [], true) && preg_match('~^[^/]+\.md$~', $path) === 1 && preg_match('~^[A-Z0-9_-]+\.md$~', $path) !== 1 && $path !== 'README.md');
        foreach (array_unique(array_merge(array_intersect($matches[1], $top), $top)) as $path) {
            $map[$path] = sanitize_title(basename($path, '.md'));
        }

        return $map;
    }

    foreach ($source['files'] as $path) {
        if (isset($tree[$path])) {
            $map[$path] = sanitize_title(str_replace('_', '-', pathinfo($path, PATHINFO_FILENAME)));
        }
    }
    foreach ($source['dirs'] ?? [] as $dir) {
        foreach (array_keys($tree) as $path) {
            if (dirname($path) === $dir && basename($path) !== 'README.md') {
                $map[$path] = 'block-'.sanitize_title(pathinfo($path, PATHINFO_FILENAME));
            }
        }
    }

    return $map;
}

/**
 * Create or update one synced page. Returns the page ID, or 0 on failure.
 *
 * @param  array<string, mixed>  $post
 */
function mh_docs_save(?\WP_Post $page, array $post, string $from, string $product, string $hash): int
{
    // An update without these would reset the publish date, author and order.
    if ($page) {
        $post += [
            'post_date' => $page->post_date,
            'post_date_gmt' => $page->post_date_gmt,
            'post_author' => (int) $page->post_author,
            'menu_order' => (int) $page->menu_order,
        ];
    }
    $id = wp_insert_post(wp_slash($post + [
        'ID' => $page->ID ?? 0,
        'post_type' => 'page',
        'post_status' => 'publish',
        'comment_status' => 'closed',
        'ping_status' => 'closed',
    ]), true);
    if (is_wp_error($id)) {
        return 0;
    }
    update_post_meta($id, '_wp_page_template', 'template-support-doc.blade.php');
    update_post_meta($id, '_mh_doc_source', $from);
    update_post_meta($id, '_mh_doc_product', $product);
    update_post_meta($id, '_mh_doc_hash', $hash);

    return $id;
}

/**
 * @param  array{repo: string, branch: string, slug: string, title: string, files?: list<string>, dirs?: list<string>, exclude?: list<string>}  $source
 */
function mh_docs_sync_source(string $product, array $source, bool $force): string
{
    $support = get_page_by_path('support');
    if (! $support instanceof \WP_Post) {
        return 'no Support page, nothing done';
    }

    $tree = mh_docs_tree($source['repo'], $source['branch']);
    if ($tree === null) {
        return 'GitHub could not be read, pages left as they are';
    }

    $raw = "https://raw.githubusercontent.com/{$source['repo']}/{$source['branch']}/";
    $ownReadme = empty($source['files']);
    $readme = $ownReadme ? mh_docs_get($raw.'README.md') : '';
    $map = $readme === null ? [] : mh_docs_map($source, $tree, $readme);
    if (! $map) {
        return 'no guides could be read, pages left as they are';
    }

    // A new or removed file changes where links point, so it re-renders every page.
    $set = md5(MH_DOCS_RENDERER.'|'.wp_json_encode($map));
    $hubPath = 'support/'.$source['slug'];
    $hubUrl = home_url('/'.$hubPath.'/');
    $hub = get_page_by_path($hubPath);

    // Never take over a page this sync did not make.
    if ($hub instanceof \WP_Post && get_post_meta($hub->ID, '_mh_doc_source', true) === '') {
        return "a page already exists at /{$hubPath}/, nothing done";
    }

    $hubPost = [
        'post_parent' => $support->ID,
        'post_name' => $source['slug'],
        'post_title' => $source['title'].' guides',
    ];
    $hubFrom = $source['repo'].'/README.md';
    // A new product page stays a draft until its guides are in.
    $hubId = $hub->ID ?? mh_docs_save(null, $hubPost + ['post_status' => 'draft'], $hubFrom, $product, '');
    if (! $hubId) {
        return 'the product page could not be saved';
    }

    $changed = 0;
    $failed = 0;
    $position = 0;
    foreach ($map as $path => $slug) {
        $position++;
        $page = get_page_by_path($hubPath.'/'.$slug);
        $hash = $tree[$path].':'.$set;

        if (! $force && $page instanceof \WP_Post && $page->post_status === 'publish'
            && get_post_meta($page->ID, '_mh_doc_hash', true) === $hash && (int) $page->menu_order === $position) {
            continue;
        }

        $text = $page instanceof \WP_Post && get_post_meta($page->ID, '_mh_doc_source', true) === ''
            ? null : mh_docs_get($raw.$path);
        if ($text === null) {
            $failed++;

            continue;
        }

        $doc = mh_docs_render($text, $path, $source, $hubUrl, $map);
        $id = mh_docs_save($page, [
            'post_parent' => $hubId,
            'post_name' => $slug,
            'post_title' => $doc['title'] !== '' ? $doc['title'] : $slug,
            'post_content' => $doc['html'],
            'post_excerpt' => $doc['excerpt'],
            'menu_order' => $position,
        ], $source['repo'].'/'.$path, $product, $hash);
        $id ? $changed++ : $failed++;
    }

    // Unpublish (never delete) guides that are no longer published from GitHub.
    foreach (get_pages(['parent' => $hubId, 'post_status' => 'publish']) ?: [] as $page) {
        $from = (string) get_post_meta($page->ID, '_mh_doc_source', true);
        if ($from !== '' && ! isset($map[substr($from, strlen($source['repo']) + 1)])) {
            wp_update_post(['ID' => $page->ID, 'post_status' => 'draft']) ? $changed++ : $failed++;
        }
    }

    // The product page: the README of a docs repository, or a list of the guides.
    if ($ownReadme) {
        $overview = mh_docs_render((string) $readme, 'README.md', $source, $hubUrl, $map);
    } else {
        $items = '';
        foreach (get_pages(['parent' => $hubId, 'sort_column' => 'menu_order']) ?: [] as $page) {
            $items .= '<li><a href="'.esc_url((string) get_permalink($page)).'">'.esc_html($page->post_title).'</a></li>';
        }
        /* translators: %s: product name */
        $intro = sprintf(__('Setup guides and help for %s. Pick a topic.', 'sage'), $source['title']);
        $overview = ['html' => mh_docs_to_blocks('<p>'.esc_html($intro).'</p><ul>'.$items.'</ul>'), 'excerpt' => $intro];
    }
    $hash = md5($overview['html']).':'.$set;
    $isDraft = get_post_status($hubId) !== 'publish';
    if ($isDraft && $failed > 0) {
        return "{$changed} updated, {$failed} failed; product page left as a draft until all guides load";
    }
    if ($force || $isDraft || get_post_meta($hubId, '_mh_doc_hash', true) !== $hash) {
        $saved = mh_docs_save(get_post($hubId), $hubPost + [
            'post_content' => $overview['html'],
            'post_excerpt' => $overview['excerpt'],
        ], $hubFrom, $product, $hash);
        if (! $saved) {
            $failed++;
        }
        $changed++;
    }

    // A guide without its own featured image shares the product page's.
    $cover = (int) get_post_thumbnail_id($hubId);
    if ($cover > 0) {
        foreach (get_pages(['parent' => $hubId, 'post_status' => 'publish']) ?: [] as $page) {
            // Only guides this source publishes. A page made by hand in WordPress is left alone.
            $isOurs = str_starts_with((string) get_post_meta($page->ID, '_mh_doc_source', true), $source['repo'].'/');
            if ($isOurs && ! has_post_thumbnail($page)) {
                set_post_thumbnail($page, $cover);
            }
        }
    }

    return "{$changed} updated, {$failed} failed, ".count($map).' guides';
}

/**
 * A Markdown or HTML guide to safe HTML, with links between guides pointing at site pages.
 *
 * @param  array{repo: string, branch: string}  $source
 * @param  array<string, string>  $map
 * @return array{title: string, excerpt: string, html: string}
 */
function mh_docs_render(string $text, string $path, array $source, string $hubUrl, array $map): array
{
    $resolve = fn (string $url, bool $isImage): string => mh_docs_url($url, $path, $source, $hubUrl, $map, $isImage);
    $html = str_ends_with($path, '.html') ? mh_docs_from_html($text, $resolve) : mh_docs_from_markdown($text, $resolve);

    // The first H1 becomes the page title.
    $title = '';
    if (preg_match('~<h1[^>]*>(.*?)</h1>~s', $html, $match)) {
        $title = trim(wp_strip_all_tags($match[1]));
        $html = preg_replace('~<h1[^>]*>.*?</h1>~s', '', $html, 1);
    }
    $excerpt = preg_match('~<p[^>]*>(.*?)</p>~s', $html, $match)
        ? wp_trim_words(html_entity_decode(wp_strip_all_tags($match[1]), ENT_QUOTES, 'UTF-8'), 28)
        : '';

    // Docs mention shortcodes by name; print them, do not run them.
    return [
        'title' => $title,
        'excerpt' => $excerpt,
        'html' => mh_docs_to_blocks(str_replace('[', '&#91;', wp_kses_post($html))),
    ];
}

/**
 * Turn a guide's clean HTML into core blocks, so each guide opens in the block editor
 * as headings, lists, tables and code instead of one Classic block.
 */
function mh_docs_to_blocks(string $html): string
{
    if (trim($html) === '') {
        return '';
    }
    $document = new \DOMDocument;
    $previous = libxml_use_internal_errors(true);
    $document->loadHTML('<?xml encoding="utf-8"><div id="mh-docs-root">'.$html.'</div>');
    libxml_clear_errors();
    libxml_use_internal_errors($previous);

    $root = $document->getElementById('mh-docs-root');

    return $root instanceof \DOMElement ? trim(mh_docs_children_to_blocks($root)) : '';
}

/** One block comment pair around its saved markup. */
function mh_docs_block(string $name, string $markup, array $attrs = []): string
{
    return get_comment_delimited_block_content('core/'.$name, $attrs, $markup)."\n\n";
}

/** The HTML inside a node. Literal shortcode brackets stay escaped. */
function mh_docs_inner_html(\DOMNode $node): string
{
    $html = '';
    foreach ($node->childNodes as $child) {
        $html .= (string) $node->ownerDocument?->saveHTML($child);
    }

    return str_replace('[', '&#91;', trim($html));
}

/** Inline HTML for a place that cannot hold blocks (a table cell or a term). */
function mh_docs_inline_html(\DOMNode $node): string
{
    $html = (string) preg_replace('~</(?:p|li|div|dt|dd)>\s*<(?:p|li|div|dt|dd)\b[^>]*>~', '<br>', mh_docs_inner_html($node));
    if (stripos($html, '<table') !== false) {
        // A cell cannot hold a table, so each nested row becomes a line of text.
        $html = (string) preg_replace('~</t[dh]>\s*<t[dh]\b[^>]*>~', ' ', $html);
        $html = (string) preg_replace('~(?:\s*</?(?:table|caption|colgroup|col|thead|tbody|tfoot|tr)\b[^>]*>\s*)+~', '<br>', $html);
        $html = (string) preg_replace('~</?t[dh]\b[^>]*>|^<br>|<br>$~', '', $html);
    }

    return trim((string) preg_replace('~</?(?:p|ul|ol|li|div|dl|dt|dd)\b[^>]*>~', '', $html));
}

/** Convert a node's children. Loose text and inline tags are gathered into paragraphs. */
function mh_docs_children_to_blocks(\DOMNode $parent): string
{
    $blocks = '';
    $inline = '';
    $flush = function () use (&$blocks, &$inline): void {
        $text = trim(str_replace('[', '&#91;', $inline));
        if ($text !== '') {
            $blocks .= mh_docs_block('paragraph', '<p>'.$text.'</p>');
        }
        $inline = '';
    };
    foreach ($parent->childNodes as $node) {
        $block = $node instanceof \DOMElement ? mh_docs_element_to_block($node) : null;
        if ($block === null) {
            $inline .= (string) $node->ownerDocument?->saveHTML($node);

            continue;
        }
        $flush();
        $blocks .= $block;
    }
    $flush();

    return $blocks;
}

/** A block for one element, or null when it is inline content. */
function mh_docs_element_to_block(\DOMElement $node): ?string
{
    $tag = strtolower($node->tagName);
    $class = trim($node->getAttribute('class'));
    $attrs = $class !== '' ? ['className' => $class] : [];
    $extra = $class !== '' ? ' '.mh_docs_attribute($class) : '';
    $id = mh_docs_id_attribute($node);

    switch ($tag) {
        case 'h1': case 'h2': case 'h3': case 'h4': case 'h5': case 'h6':
            $level = max(2, (int) $tag[1]);

            return mh_docs_block(
                'heading',
                "<h{$level} class=\"wp-block-heading{$extra}\"{$id}>".mh_docs_inner_html($node)."</h{$level}>",
                ($level !== 2 ? ['level' => $level] : []) + $attrs
            );

        case 'p':
            $images = $node->getElementsByTagName('img');
            if ($images->length === 1 && trim($node->textContent) === '' && $node->getElementsByTagName('a')->length === 0) {
                return mh_docs_image_block($images->item(0));
            }
            $text = mh_docs_inner_html($node);

            return $text === '' ? '' : mh_docs_block('paragraph', '<p'.($class !== '' ? ' class="'.mh_docs_attribute($class).'"' : '').$id.'>'.$text.'</p>', $attrs);

        case 'img':
            return mh_docs_image_block($node);

        case 'ul': case 'ol':
            return mh_docs_list_to_blocks($node);

        case 'dl':
            return mh_docs_definitions_block($node, $id);

        case 'pre':
            $code = $node->getElementsByTagName('code')->item(0);
            $language = $code instanceof \DOMElement && preg_match('~\blanguage-[\w-]+~', $code->getAttribute('class'), $match) ? $match[0] : '';
            // esc_html() leaves an entity that is already in the text alone, so a sample that shows "&lt;" would print "<".
            $text = str_replace('[', '&#91;', htmlspecialchars(rtrim($node->textContent), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8', true));
            $id = $id !== '' || ! $code instanceof \DOMElement ? $id : mh_docs_id_attribute($code);

            return mh_docs_block(
                'code',
                '<pre'.$id.' class="wp-block-code'.($language !== '' ? ' '.$language : '').'"><code>'.$text.'</code></pre>',
                $language !== '' ? ['className' => $language] : []
            );

        case 'table':
            return mh_docs_table_block($node);

        case 'blockquote':
            return mh_docs_block('quote', '<blockquote'.$id.' class="wp-block-quote">'.trim(mh_docs_children_to_blocks($node)).'</blockquote>');

        case 'hr':
            return mh_docs_block('separator', '<hr class="wp-block-separator has-alpha-channel-opacity"/>');

        case 'details':
            $summary = '';
            foreach (iterator_to_array($node->childNodes) as $child) {
                if ($child->nodeName === 'summary') {
                    $summary = mh_docs_inline_html($child);
                    $node->removeChild($child);
                }
            }

            return mh_docs_block('details', '<details'.$id.' class="wp-block-details"><summary>'.$summary.'</summary>'.trim(mh_docs_children_to_blocks($node)).'</details>');

        case 'div': case 'section': case 'article': case 'header': case 'footer': case 'main': case 'aside': case 'figure': case 'figcaption': case 'address':
            $inner = trim(mh_docs_children_to_blocks($node));
            if ($inner === '') {
                return '';
            }
            // A styled box or a link target keeps its wrapper. Plain wrappers are dropped.
            if (preg_match('~\bnote\b~', $class) || $id !== '') {
                return mh_docs_block('group', "<div{$id} class=\"wp-block-group{$extra}\">".$inner.'</div>', $attrs);
            }

            return $inner."\n\n";
    }

    return null;
}

/** An escaped attribute value. WordPress also runs shortcodes inside attributes, so brackets are escaped too. Keep esc_attr(): the editor marks double-encoded entities as invalid. */
function mh_docs_attribute(string $value): string
{
    return str_replace('[', '&#91;', esc_attr($value));
}

/** The id attribute of an element, so links to it keep working, or nothing. */
function mh_docs_id_attribute(\DOMElement $node): string
{
    return $node->getAttribute('id') !== '' ? ' id="'.mh_docs_attribute($node->getAttribute('id')).'"' : '';
}

/**
 * The children of a list or list item. A div that holds block content is replaced by its own children.
 *
 * @return list<\DOMNode>
 */
function mh_docs_unwrap_divs(\DOMElement $parent): array
{
    $nodes = [];
    foreach ($parent->childNodes as $child) {
        $hasBlocks = $child instanceof \DOMElement && $child->nodeName === 'div'
            && (new \DOMXPath($child->ownerDocument))->query('.//pre|.//table|.//blockquote|.//figure|.//details|.//dl|.//ul|.//ol|.//dt|.//dd|.//img', $child)->length > 0;
        array_push($nodes, ...($hasBlocks ? mh_docs_unwrap_divs($child) : [$child]));
    }

    return $nodes;
}

/** A definition list as a list: the terms in bold, then their definitions. */
function mh_docs_definitions_block(\DOMElement $list, string $id): string
{
    $groups = [];
    foreach (mh_docs_unwrap_divs($list) as $child) {
        if (! $child instanceof \DOMElement) {
            continue;
        }
        $last = array_key_last($groups);
        if ($child->nodeName === 'dt') {
            // A term after a definition starts a new group. Terms in a row share one.
            if ($last === null || $groups[$last]['definitions'] !== []) {
                $groups[] = ['terms' => [], 'definitions' => []];
                $last = array_key_last($groups);
            }
            $groups[$last]['terms'][] = '<strong'.mh_docs_id_attribute($child).'>'.mh_docs_inline_html($child).'</strong>';
        } elseif ($child->nodeName === 'dd') {
            $last ??= 0;
            $groups[$last]['terms'] ??= [];
            $groups[$last]['definitions'][] = mh_docs_inline_html($child);
        }
    }
    $items = '';
    foreach ($groups as $group) {
        $items .= mh_docs_block('list-item', '<li>'.implode('<br>', array_merge($group['terms'], $group['definitions'])).'</li>');
    }

    return $items === '' ? '' : mh_docs_block('list', '<ul'.$id.' class="wp-block-list">'.trim($items).'</ul>');
}

function mh_docs_image_block(\DOMElement $image): string
{
    return mh_docs_block('image', sprintf(
        '<figure%s class="wp-block-image"><img src="%s" alt="%s"/></figure>',
        mh_docs_id_attribute($image),
        esc_url($image->getAttribute('src')),
        mh_docs_attribute($image->getAttribute('alt'))
    ));
}

/**
 * A list block. List items can only hold text and then nested lists. Anything else, and
 * everything that follows it in the item, goes after the item in its original order. A
 * numbered list then picks up where it left off.
 */
function mh_docs_list_to_blocks(\DOMElement $list): string
{
    $ordered = strtolower($list->tagName) === 'ol';
    $entries = [];
    foreach ($list->childNodes as $item) {
        if ($item instanceof \DOMElement && strtolower($item->tagName) === 'li') {
            $entries[] = $item;
        }
    }
    $isReversed = $ordered && $list->hasAttribute('reversed');
    $start = is_numeric($list->getAttribute('start')) ? (int) $list->getAttribute('start') : ($isReversed ? count($entries) : 1);
    $type = ['a' => 'lower-alpha', 'A' => 'upper-alpha', 'i' => 'lower-roman', 'I' => 'upper-roman'][$list->getAttribute('type')] ?? '';
    $number = $start;
    $id = mh_docs_id_attribute($list);
    $items = '';
    $out = '';

    foreach ($entries as $item) {
        // The list block has no number per item, so an item that sets its own starts a new list.
        if ($ordered && is_numeric($item->getAttribute('value')) && (int) $item->getAttribute('value') !== $number) {
            $out .= mh_docs_list_block($items, $ordered, $start, $id, $isReversed, $type);
            $id = $items === '' ? $id : '';
            $items = '';
            $start = $number = (int) $item->getAttribute('value');
        }
        [$inside, $after] = mh_docs_list_item_parts($item);
        $items .= mh_docs_block('list-item', '<li'.mh_docs_id_attribute($item).'>'.$inside.'</li>');
        $number += $isReversed ? -1 : 1;
        if ($after !== '') {
            $out .= mh_docs_list_block($items, $ordered, $start, $id, $isReversed, $type).$after;
            $items = '';
            $id = '';
            $start = $number;
        }
    }

    return $out.mh_docs_list_block($items, $ordered, $start, $id, $isReversed, $type);
}

/**
 * What stays inside a list item, and the blocks that have to follow it.
 *
 * @return array{0: string, 1: string}
 */
function mh_docs_list_item_parts(\DOMElement $item): array
{
    $text = '';
    $nested = '';
    $after = '';
    $loose = '';
    $flush = function () use (&$loose, &$after): void {
        if (trim($loose) !== '') {
            $after .= mh_docs_block('paragraph', '<p>'.trim($loose).'</p>');
        }
        $loose = '';
    };
    foreach (mh_docs_unwrap_divs($item) as $child) {
        $tag = strtolower($child->nodeName);
        $isList = in_array($tag, ['ul', 'ol'], true);
        $isPicture = $tag === 'p' && $child instanceof \DOMElement && trim($child->textContent) === '' && $child->getElementsByTagName('img')->length > 0;
        $isBlock = $isPicture || in_array($tag, ['pre', 'table', 'blockquote', 'figure', 'details', 'dl'], true);

        if ($child instanceof \DOMElement && $isList && $after === '' && trim($loose) === '') {
            $nested .= mh_docs_list_to_blocks($child);
        } elseif ($child instanceof \DOMElement && ($isList || $isBlock)) {
            $flush();
            $after .= (string) mh_docs_element_to_block($child);
        } elseif ($nested !== '' || $after !== '') {
            if (in_array($tag, ['p', 'div'], true)) {
                $flush();
                $loose = mh_docs_inline_html($child);
                $flush();
            } else {
                $loose .= str_replace('[', '&#91;', (string) $child->ownerDocument?->saveHTML($child));
            }
        } elseif (in_array($tag, ['p', 'div'], true)) {
            $text .= (trim($text) !== '' ? '<br>' : '').mh_docs_inline_html($child);
        } else {
            $text .= str_replace('[', '&#91;', (string) $child->ownerDocument?->saveHTML($child));
        }
    }
    $flush();

    return [trim($text).trim($nested), $after];
}

/** One list block around its list-item blocks, or nothing when there are none. */
function mh_docs_list_block(string $items, bool $ordered, int $start, string $id = '', bool $isReversed = false, string $type = ''): string
{
    if ($items === '') {
        return '';
    }
    if (! $ordered) {
        return mh_docs_block('list', '<ul'.$id.' class="wp-block-list">'.trim($items).'</ul>');
    }

    $hasStart = $isReversed || $start !== 1;

    return mh_docs_block(
        'list',
        '<ol'.$id.($isReversed ? ' reversed' : '').($hasStart ? " start=\"{$start}\"" : '').($type !== '' ? " style=\"list-style-type:{$type}\"" : '').' class="wp-block-list">'.trim($items).'</ol>',
        ['ordered' => true] + ($isReversed ? ['reversed' => true] : []) + ($hasStart ? ['start' => $start] : []) + ($type !== '' ? ['type' => $type] : [])
    );
}

function mh_docs_table_block(\DOMElement $table): string
{
    $sections = ['thead' => '', 'tbody' => '', 'tfoot' => ''];
    foreach ($table->getElementsByTagName('tr') as $row) {
        // Rows of a table inside a cell stay in that cell.
        $owner = $row->parentNode?->nodeName === 'table' ? $row->parentNode : $row->parentNode?->parentNode;
        if (! $owner?->isSameNode($table)) {
            continue;
        }
        $cells = '';
        $allHeaders = true;
        foreach ($row->childNodes as $cell) {
            if (! $cell instanceof \DOMElement || ! in_array($cell->tagName, ['th', 'td'], true)) {
                continue;
            }
            $allHeaders = $allHeaders && $cell->tagName === 'th';
            $span = '';
            foreach (['colspan', 'rowspan'] as $name) {
                $size = (int) $cell->getAttribute($name);
                // rowspan="0" means "to the end of this group". Groups can be merged here, so write the real count.
                if ($name === 'rowspan' && trim($cell->getAttribute($name)) === '0') {
                    $size = 1 + (int) (new \DOMXPath($row->ownerDocument))->evaluate('count(following-sibling::tr)', $row);
                }
                $span .= $size > 1 ? " {$name}=\"{$size}\"" : '';
            }
            $cells .= "<{$cell->tagName}{$span}>".mh_docs_inline_html($cell)."</{$cell->tagName}>";
        }
        $parent = strtolower((string) $row->parentNode->nodeName);
        $section = isset($sections[$parent]) ? $parent : 'tbody';
        if ($section === 'tbody' && $allHeaders && $sections['thead'] === '' && $sections['tbody'] === '') {
            $section = 'thead';
        }
        $sections[$section] .= '<tr>'.$cells.'</tr>';
    }
    $markup = '';
    foreach ($sections as $name => $rows) {
        $markup .= $rows !== '' ? "<{$name}>{$rows}</{$name}>" : '';
    }

    $title = $table->getElementsByTagName('caption')->item(0);
    $caption = $title !== null && $title->parentNode->isSameNode($table) ? mh_docs_inline_html($title) : '';
    $caption = $caption !== '' ? '<figcaption class="wp-element-caption">'.$caption.'</figcaption>' : '';

    return $markup === '' ? '' : mh_docs_block(
        'table',
        '<figure'.mh_docs_id_attribute($table).' class="wp-block-table doc-table"><table>'.$markup.'</table>'.$caption.'</figure>',
        ['hasFixedLayout' => false, 'className' => 'doc-table']
    );
}

/**
 * @param  callable(string, bool): string  $resolve
 */
function mh_docs_from_markdown(string $markdown, callable $resolve): string
{
    $converter = new GithubFlavoredMarkdownConverter([
        'html_input' => 'strip',
        'allow_unsafe_links' => false,
        'heading_permalink' => [
            'id_prefix' => '',
            'fragment_prefix' => '',
            'apply_id_to_heading' => true,
            'insert' => 'none',
        ],
    ]);
    $environment = $converter->getEnvironment();
    $environment->addExtension(new HeadingPermalinkExtension);
    $environment->addEventListener(DocumentParsedEvent::class, function (DocumentParsedEvent $event) use ($resolve): void {
        foreach ($event->getDocument()->iterator() as $node) {
            if ($node instanceof Image) {
                $node->setUrl($resolve($node->getUrl(), true));
                $node->data->set('attributes/loading', 'lazy');
            } elseif ($node instanceof Link) {
                $node->setUrl($resolve($node->getUrl(), false));
            }
        }
    });

    return (string) $converter->convert($markdown);
}

/**
 * The reading content of an HTML guide: its main element, without page chrome.
 *
 * @param  callable(string, bool): string  $resolve
 */
function mh_docs_from_html(string $page, callable $resolve): string
{
    $document = new \DOMDocument;
    $previous = libxml_use_internal_errors(true);
    $document->loadHTML('<?xml encoding="utf-8">'.$page);
    libxml_clear_errors();
    libxml_use_internal_errors($previous);

    $root = $document->getElementsByTagName('main')->item(0)
        ?? $document->getElementsByTagName('article')->item(0)
        ?? $document->getElementsByTagName('body')->item(0);
    if (! $root instanceof \DOMElement) {
        return '';
    }

    // Comments survive kses, and WordPress runs `<!-- wp:… -->` comments as blocks.
    foreach (iterator_to_array((new \DOMXPath($document))->query('.//comment()', $root)) as $comment) {
        $comment->parentNode?->removeChild($comment);
    }
    foreach (['script', 'style', 'nav', 'svg', 'form', 'button'] as $tag) {
        foreach (iterator_to_array($root->getElementsByTagName($tag)) as $node) {
            $node->parentNode?->removeChild($node);
        }
    }
    foreach ($root->getElementsByTagName('a') as $link) {
        $link->setAttribute('href', $resolve($link->getAttribute('href'), false));
        $link->removeAttribute('target');
    }
    foreach ($root->getElementsByTagName('img') as $image) {
        $image->setAttribute('src', $resolve($image->getAttribute('src'), true));
        $image->setAttribute('loading', 'lazy');
    }

    $html = '';
    foreach ($root->childNodes as $child) {
        $html .= $document->saveHTML($child);
    }

    return $html;
}

/**
 * Resolve a link or image path found in the file at $from.
 *
 * @param  array{repo: string, branch: string, files?: list<string>}  $source
 * @param  array<string, string>  $map
 */
function mh_docs_url(string $url, string $from, array $source, string $hubUrl, array $map, bool $isImage): string
{
    if ($url === '' || $url[0] === '#' || preg_match('~^([a-z][a-z0-9+.-]*:|//)~i', $url)) {
        return $url;
    }

    [$relative, $fragment] = array_pad(explode('#', $url, 2), 2, '');
    $parts = $relative !== '' && $relative[0] === '/' || dirname($from) === '.' ? [] : explode('/', dirname($from));
    foreach (explode('/', $relative) as $part) {
        if ($part === '..') {
            array_pop($parts);
        } elseif ($part !== '' && $part !== '.') {
            $parts[] = $part;
        }
    }
    $path = implode('/', $parts);
    $anchor = $fragment === '' ? '' : '#'.$fragment;

    if ($isImage) {
        return "https://raw.githubusercontent.com/{$source['repo']}/{$source['branch']}/{$path}";
    }
    if (isset($map[$path])) {
        return $hubUrl.$map[$path].'/'.$anchor;
    }
    if (empty($source['files']) && $path === 'README.md' || str_ends_with($path, '/index.html')) {
        return $hubUrl.$anchor;
    }
    // HTML shows as source on GitHub, so serve unpublished HTML from the CDN.
    $base = str_ends_with($path, '.html')
        ? "https://cdn.jsdelivr.net/gh/{$source['repo']}@{$source['branch']}/"
        : "https://github.com/{$source['repo']}/blob/{$source['branch']}/";

    return $base.$path.$anchor;
}

/**
 * The synced product page for a catalog slug, if it is published.
 */
function mh_docs_hub_page(string $product): ?\WP_Post
{
    $source = mh_docs_sources()[$product] ?? null;
    $page = $source ? get_page_by_path('support/'.$source['slug']) : null;

    return $page instanceof \WP_Post && $page->post_status === 'publish' ? $page : null;
}

/**
 * Swap a docs repository link for the synced site page, when there is one.
 */
function mh_docs_localize_url(string $product, string $url): string
{
    $source = mh_docs_sources()[$product] ?? null;
    $hub = mh_docs_hub_page($product);
    if (! $source || ! $hub) {
        return $url;
    }

    [$owner, $name] = explode('/', $source['repo']);
    $root = "https://github.com/{$source['repo']}";
    if (rtrim($url, '/') === $root) {
        return (string) get_permalink($hub);
    }

    $path = '';
    foreach ([
        "{$root}/blob/{$source['branch']}/" => '',
        "https://cdn.jsdelivr.net/gh/{$source['repo']}@{$source['branch']}/" => '',
        "https://{$owner}.github.io/{$name}/" => 'docs/',
    ] as $prefix => $folder) {
        if (str_starts_with($url, $prefix)) {
            $path = $folder.substr($url, strlen($prefix));
        }
    }
    if ($path === '') {
        return $url;
    }
    // A product whose README is not synced keeps its README link on GitHub.
    if (($path === 'README.md' && empty($source['files'])) || str_ends_with($path, '/index.html')) {
        return (string) get_permalink($hub);
    }
    foreach (get_pages(['parent' => $hub->ID]) ?: [] as $page) {
        if (get_post_meta($page->ID, '_mh_doc_source', true) === $source['repo'].'/'.$path) {
            return (string) get_permalink($page);
        }
    }

    return $url;
}

add_action('admin_notices', function (): void {
    $screen = get_current_screen();
    $post = get_post();
    if (! $screen || $screen->base !== 'post' || ! $post) {
        return;
    }
    $from = (string) get_post_meta($post->ID, '_mh_doc_source', true);
    if ($from === '') {
        return;
    }
    echo '<div class="notice notice-warning"><p>';
    echo esc_html(sprintf(
        /* translators: %s: GitHub repository and file path */
        __('This page is synced from GitHub (%s). Edits made here are overwritten, and a drafted page is published again. To remove it, delete the file in GitHub.', 'sage'),
        $from
    ));
    echo '</p></div>';
});
