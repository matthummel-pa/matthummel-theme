<?php

/**
 * Share journal posts to Bluesky: AI summary + link, auto-post on publish.
 */

namespace App;

defined('ABSPATH') || exit;

/** Bluesky post limit (graphemes). Leave room for link line. */
const MH_BLUESKY_TEXT_MAX = 260;

/** Hard limit for any one Bluesky post. */
const MH_BLUESKY_POST_LIMIT = 300;

const MH_BLUESKY_OPTIONS_META = '_mh_bluesky_options';

/**
 * Bluesky handle (e.g. matthummel.bsky.social).
 */
function mh_bluesky_handle(): string
{
    $mod = function_exists('get_theme_mod') ? trim((string) get_theme_mod('mh_bluesky_handle', '')) : '';
    if ($mod === '') {
        $mod = 'matthummel.bsky.social';
    }

    return (string) apply_filters('mh/bluesky_handle', $mod);
}

/**
 * Recent public Bluesky posts (no app password).
 *
 * @return list<array{network: string, title: string, url: string, when: string, text: string}>
 */
function mh_bluesky_public_posts(int $limit = 4): array
{
    $limit = max(1, min(8, $limit));
    $handle = mh_bluesky_handle();
    $key = 'mh_bsky_pub_'.md5($handle.(string) $limit);
    $cached = get_transient($key);
    if (is_array($cached)) {
        return $cached;
    }

    $out = [];
    $url = add_query_arg([
        'actor' => $handle,
        'filter' => 'posts_no_replies',
        'limit' => $limit,
    ], 'https://public.api.bsky.app/xrpc/app.bsky.feed.getAuthorFeed');
    $res = wp_remote_get($url, [
        'timeout' => 8,
        'headers' => [
            'Accept' => 'application/json',
            'User-Agent' => 'matthummel-theme',
        ],
    ]);

    if (! is_wp_error($res) && (int) wp_remote_retrieve_response_code($res) === 200) {
        $json = json_decode((string) wp_remote_retrieve_body($res), true);
        $feed = is_array($json) ? ($json['feed'] ?? []) : [];
        foreach ((array) $feed as $row) {
            if (! is_array($row)) {
                continue;
            }
            $post = is_array($row['post'] ?? null) ? $row['post'] : [];
            $record = is_array($post['record'] ?? null) ? $post['record'] : [];
            $text = trim((string) ($record['text'] ?? ''));
            $uri = (string) ($post['uri'] ?? '');
            $rkey = $uri !== '' ? basename(str_replace('\\', '/', $uri)) : '';
            if ($text === '' || $rkey === '') {
                continue;
            }
            $out[] = [
                'network' => 'Bluesky',
                'title' => wp_trim_words($text, 12, '…'),
                'url' => 'https://bsky.app/profile/'.rawurlencode($handle).'/post/'.rawurlencode($rkey),
                'when' => (string) ($post['indexedAt'] ?? ''),
                'text' => wp_trim_words($text, 28, '…'),
            ];
            if (count($out) >= $limit) {
                break;
            }
        }
    }

    set_transient($key, $out, $out === [] ? 15 * MINUTE_IN_SECONDS : 3 * HOUR_IN_SECONDS);

    return $out;
}

/**
 * App password from Customizer or wp-config constant.
 */
function mh_bluesky_app_password(): string
{
    if (defined('MH_BLUESKY_APP_PASSWORD') && is_string(MH_BLUESKY_APP_PASSWORD) && MH_BLUESKY_APP_PASSWORD !== '') {
        return trim(MH_BLUESKY_APP_PASSWORD);
    }
    $mod = function_exists('get_theme_mod') ? trim((string) get_theme_mod('mh_bluesky_app_password', '')) : '';

    return (string) apply_filters('mh/bluesky_app_password', $mod);
}

/**
 * Reuse the OpenAI key from DEV.to export settings.
 */
function mh_bluesky_ai_token(): string
{
    return mh_devto_ai_token();
}

function mh_bluesky_auto_share_enabled(): bool
{
    if (mh_bluesky_app_password() === '') {
        return false;
    }

    return (bool) apply_filters(
        'mh/bluesky_auto_share',
        (bool) get_theme_mod('mh_bluesky_auto_share', true)
    );
}

/**
 * Resolve PDS base URL for API calls (defaults to bsky.social).
 */
function mh_bluesky_pds_url(): string
{
    $custom = function_exists('get_theme_mod') ? trim((string) get_theme_mod('mh_bluesky_pds', '')) : '';
    if ($custom !== '') {
        return untrailingslashit($custom);
    }

    $handle = mh_bluesky_handle();
    $resolved = mh_bluesky_resolve_pds($handle);

    return (string) apply_filters('mh/bluesky_pds_url', $resolved ?: 'https://bsky.social');
}

/**
 * @return array{accessJwt: string, did: string}|null
 */
function mh_bluesky_session(bool $force = false): ?array
{
    $key = 'mh_bluesky_session_v1';
    if (! $force) {
        $cached = get_transient($key);
        if (is_array($cached) && ! empty($cached['accessJwt']) && ! empty($cached['did'])) {
            return $cached;
        }
    }

    $identifier = mh_bluesky_handle();
    $password = mh_bluesky_app_password();
    if ($password === '') {
        return null;
    }

    $pds = mh_bluesky_pds_url();
    $res = wp_remote_post($pds.'/xrpc/com.atproto.server.createSession', [
        'timeout' => 20,
        'headers' => [
            'Content-Type' => 'application/json',
            'User-Agent' => 'matthummel.com',
        ],
        'body' => wp_json_encode([
            'identifier' => $identifier,
            'password' => $password,
        ]),
    ]);

    if (is_wp_error($res) || wp_remote_retrieve_response_code($res) !== 200) {
        return null;
    }

    $body = json_decode((string) wp_remote_retrieve_body($res), true);
    if (! is_array($body) || empty($body['accessJwt']) || empty($body['did'])) {
        return null;
    }

    $session = [
        'accessJwt' => (string) $body['accessJwt'],
        'did' => (string) $body['did'],
    ];
    set_transient($key, $session, 50 * MINUTE_IN_SECONDS);

    return $session;
}

function mh_bluesky_resolve_pds(string $handle): string
{
    $res = wp_remote_get('https://bsky.social/xrpc/com.atproto.identity.resolveHandle?handle='.rawurlencode($handle), [
        'timeout' => 12,
        'headers' => ['User-Agent' => 'matthummel.com'],
    ]);
    if (is_wp_error($res) || wp_remote_retrieve_response_code($res) !== 200) {
        return 'https://bsky.social';
    }
    $body = json_decode((string) wp_remote_retrieve_body($res), true);
    $did = is_array($body) ? (string) ($body['did'] ?? '') : '';
    if ($did === '') {
        return 'https://bsky.social';
    }

    $docUrl = str_starts_with($did, 'did:web:')
        ? 'https://'.substr($did, 8).'/.well-known/did.json'
        : 'https://plc.directory/'.$did;

    $docRes = wp_remote_get($docUrl, [
        'timeout' => 12,
        'headers' => ['User-Agent' => 'matthummel.com'],
    ]);
    if (is_wp_error($docRes) || wp_remote_retrieve_response_code($docRes) !== 200) {
        return 'https://bsky.social';
    }

    $doc = json_decode((string) wp_remote_retrieve_body($docRes), true);
    if (! is_array($doc) || empty($doc['service']) || ! is_array($doc['service'])) {
        return 'https://bsky.social';
    }

    foreach ($doc['service'] as $service) {
        if (! is_array($service)) {
            continue;
        }
        if (($service['id'] ?? '') === '#atproto_pds' && ! empty($service['serviceEndpoint'])) {
            return untrailingslashit((string) $service['serviceEndpoint']);
        }
    }

    return 'https://bsky.social';
}

function mh_bluesky_grapheme_len(string $text): int
{
    if (function_exists('grapheme_strlen')) {
        return grapheme_strlen($text);
    }

    return mb_strlen($text, 'UTF-8');
}

function mh_bluesky_trim_text(string $text, int $max = MH_BLUESKY_TEXT_MAX): string
{
    // Keep line breaks; collapse other spacing.
    $text = preg_replace('/[^\S\n]+/u', ' ', str_replace("\r", '', $text)) ?? $text;
    $text = trim(preg_replace(['/ ?\n ?/u', '/\n{3,}/u'], ["\n", "\n\n"], $text) ?? $text);
    if (mh_bluesky_grapheme_len($text) <= $max) {
        return $text;
    }

    $cut = mb_substr($text, 0, max(0, $max - 1), 'UTF-8');
    $cut = preg_replace('/\s+\S*$/u', '', $cut) ?? $cut;
    $cut = rtrim($cut, '.,;:!?');

    return rtrim($cut).'…';
}

/**
 * Build link facet byte indices for AT Protocol rich text.
 *
 * @return array{text: string, facets: list<array<string, mixed>>}
 */
function mh_bluesky_with_link(string $body, string $url): array
{
    $body = trim($body);
    $url = esc_url_raw($url);
    $prefix = $body === '' ? '' : $body."\n\n";
    $full = $prefix.$url;
    $byteStart = strlen($prefix);
    $byteEnd = strlen($full);

    return [
        'text' => $full,
        'facets' => [[
            'index' => [
                'byteStart' => $byteStart,
                'byteEnd' => $byteEnd,
            ],
            'features' => [[
                '$type' => 'app.bsky.richtext.facet#link',
                'uri' => $url,
            ]],
        ]],
    ];
}

/**
 * Rule-based Bluesky copy from title + excerpt.
 */
function mh_bluesky_rule_compose(\WP_Post $post): string
{
    $title = html_entity_decode(get_the_title($post), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $excerpt = has_excerpt($post)
        ? get_the_excerpt($post)
        : wp_trim_words(wp_strip_all_tags((string) $post->post_content), 22);

    $excerpt = html_entity_decode(wp_strip_all_tags($excerpt), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $line = $title;
    if ($excerpt !== '' && ! str_contains(strtolower($excerpt), strtolower($title))) {
        $line .= ' — '.$excerpt;
    }

    return mh_bluesky_trim_text($line);
}

/**
 * Optional OpenAI summary for Bluesky. Fails soft.
 */
function mh_bluesky_ai_compose(\WP_Post $post): ?string
{
    $useProviders = function_exists(__NAMESPACE__.'\\mh_social_ai_complete') && mh_social_ai_available();
    $token = $useProviders ? 'provider' : mh_bluesky_ai_token();
    if ($token === '') {
        return null;
    }

    $title = get_the_title($post);
    $excerpt = has_excerpt($post)
        ? get_the_excerpt($post)
        : wp_trim_words(wp_strip_all_tags((string) $post->post_content), 40);
    $excerpt = wp_strip_all_tags($excerpt);

    $prompt = "Write one Bluesky post announcing my new blog article.\n"
        .'Voice: first person (I/my). Plain, specific, no hashtag spam, no fake metrics.'."\n"
        .'Max '.MH_BLUESKY_TEXT_MAX.' characters. Do NOT include the URL — I append it.'."\n"
        ."Return ONLY the post text, no quotes or labels.\n\n"
        .mh_social_rules_prompt((int) $post->ID, 'bluesky')."\n"
        ."Title: {$title}\n"
        ."Summary: {$excerpt}";

    if ($useProviders) {
        $text = mh_social_ai_complete('You write short social posts for a WordPress developer blog.', $prompt, 300);

        // Added here too, so auto-share on publish opens with the same line.
        $line = mh_social_audience_line((int) $post->ID, 'bluesky');

        return $text === null ? null : mh_bluesky_trim_text(trim($line.' '.$text));
    }

    $res = wp_remote_post('https://api.openai.com/v1/chat/completions', [
        'timeout' => 30,
        'headers' => [
            'Authorization' => 'Bearer '.$token,
            'Content-Type' => 'application/json',
            'User-Agent' => 'matthummel.com',
        ],
        'body' => wp_json_encode([
            'model' => apply_filters('mh/bluesky_ai_model', apply_filters('mh/devto_ai_model', 'gpt-4o-mini')),
            'temperature' => 0.5,
            'messages' => [
                ['role' => 'system', 'content' => 'You write short social posts for a WordPress developer blog.'],
                ['role' => 'user', 'content' => $prompt],
            ],
        ]),
    ]);

    if (is_wp_error($res) || wp_remote_retrieve_response_code($res) !== 200) {
        return null;
    }

    $body = json_decode((string) wp_remote_retrieve_body($res), true);
    $text = trim((string) ($body['choices'][0]['message']['content'] ?? ''));
    if ($text === '') {
        return null;
    }

    $text = trim($text, " \t\n\r\0\x0B\"'");

    return mh_bluesky_trim_text($text);
}

/**
 * Prepare Bluesky post text + facets for a journal post.
 *
 * @return array{ok: bool, body: string, text: string, facets: list<array<string, mixed>>, url: string, message: string}
 */
function mh_bluesky_prepare_share(int $postId, bool $useAi = true, bool $fresh = false): array
{
    $post = get_post($postId);
    if (! $post instanceof \WP_Post || $post->post_type !== 'post') {
        return [
            'ok' => false,
            'body' => '',
            'text' => '',
            'facets' => [],
            'url' => '',
            'message' => 'Not a journal post.',
        ];
    }

    $url = (string) get_permalink($post);
    if ($url === '') {
        return [
            'ok' => false,
            'body' => '',
            'text' => '',
            'facets' => [],
            'url' => '',
            'message' => 'Post has no URL yet.',
        ];
    }

    // $fresh writes a new draft and ignores the saved text.
    $custom = $fresh ? '' : trim((string) get_post_meta($postId, '_mh_bluesky_custom_text', true));
    if ($custom !== '') {
        $body = mh_bluesky_trim_text($custom, mh_bluesky_text_limit(mh_bluesky_options($postId)['embed'], $url));
        $usedAi = false;
    } elseif ($useAi) {
        $ai = mh_bluesky_ai_compose($post);
        $body = is_string($ai) && $ai !== '' ? $ai : mh_bluesky_rule_compose($post);
        $usedAi = is_string($ai) && $ai !== '';
    } else {
        $body = mh_bluesky_rule_compose($post);
        $usedAi = false;
    }

    $body = (string) apply_filters('mh/bluesky_post_body', $body, $post);
    $linked = mh_bluesky_payload($body, $url, mh_bluesky_options($postId)['embed']);
    $linked = (array) apply_filters('mh/bluesky_post_payload', $linked, $post);

    return [
        'ok' => true,
        'body' => $body,
        'text' => (string) ($linked['text'] ?? ''),
        'facets' => is_array($linked['facets'] ?? null) ? $linked['facets'] : [],
        'url' => $url,
        'message' => $custom !== ''
            ? 'Using your Bluesky text. Use Revise to change it, or clear the box and generate again.'
            : ($usedAi ? 'AI summary ready.' : 'Rule-based summary ready.'),
    ];
}

/**
 * Publish a prepared post to Bluesky.
 *
 * @param  array{text: string, facets: list<array<string, mixed>>, lang?: string, tags?: list<string>, embed?: array<string, mixed>}  $payload
 * @return array{ok: bool, uri: string, cid: string, url: string, message: string}
 */
function mh_bluesky_create_post(array $payload): array
{
    $session = mh_bluesky_session();
    if ($session === null) {
        return [
            'ok' => false,
            'uri' => '',
            'cid' => '',
            'url' => '',
            'message' => 'Add a Bluesky app password under Appearance → Customize → Bluesky.',
        ];
    }

    $pds = mh_bluesky_pds_url();
    $record = [
        '$type' => 'app.bsky.feed.post',
        'text' => $payload['text'],
        'createdAt' => gmdate('Y-m-d\TH:i:s\Z'),
        'langs' => [(string) ($payload['lang'] ?? 'en')],
    ];
    foreach (['facets', 'embed', 'tags'] as $part) {
        if (! empty($payload[$part])) {
            $record[$part] = $payload[$part];
        }
    }

    $res = wp_remote_post($pds.'/xrpc/com.atproto.repo.createRecord', [
        'timeout' => 25,
        'headers' => [
            'Authorization' => 'Bearer '.$session['accessJwt'],
            'Content-Type' => 'application/json',
            'User-Agent' => 'matthummel.com',
        ],
        'body' => wp_json_encode([
            'repo' => $session['did'],
            'collection' => 'app.bsky.feed.post',
            'record' => $record,
        ]),
    ]);

    if (is_wp_error($res)) {
        return [
            'ok' => false,
            'uri' => '',
            'cid' => '',
            'url' => '',
            'message' => $res->get_error_message(),
        ];
    }

    $code = (int) wp_remote_retrieve_response_code($res);
    $body = json_decode((string) wp_remote_retrieve_body($res), true);
    if ($code === 401) {
        delete_transient('mh_bluesky_session_v1');
        $session = mh_bluesky_session(true);
        if ($session !== null) {
            return mh_bluesky_create_post($payload);
        }
    }
    if ($code < 200 || $code >= 300 || ! is_array($body)) {
        $err = is_array($body) ? wp_json_encode($body) : (string) wp_remote_retrieve_body($res);

        return [
            'ok' => false,
            'uri' => '',
            'cid' => '',
            'url' => '',
            'message' => 'Bluesky API error ('.$code.'): '.$err,
        ];
    }

    $uri = (string) ($body['uri'] ?? '');
    $cid = (string) ($body['cid'] ?? '');
    $webUrl = mh_bluesky_uri_to_url($uri);

    return [
        'ok' => true,
        'uri' => $uri,
        'cid' => $cid,
        'url' => $webUrl,
        'message' => 'Posted to Bluesky.',
    ];
}

function mh_bluesky_uri_to_url(string $uri): string
{
    if ($uri === '' || ! str_contains($uri, 'app.bsky.feed.post/')) {
        return '';
    }
    $parts = explode('/', $uri);
    $rkey = end($parts);
    $handle = mh_bluesky_handle();

    return 'https://bsky.app/profile/'.rawurlencode($handle).'/post/'.rawurlencode((string) $rkey);
}

/**
 * Share a journal post to Bluesky.
 *
 * @return array{ok: bool, body: string, text: string, uri: string, url: string, message: string}
 */
function mh_bluesky_share_post(int $postId, bool $useAi = true, bool $force = false): array
{
    if (! $force && get_post_meta($postId, '_mh_bluesky_uri', true)) {
        return [
            'ok' => true,
            'body' => (string) get_post_meta($postId, '_mh_bluesky_body', true),
            'text' => (string) get_post_meta($postId, '_mh_bluesky_text', true),
            'uri' => (string) get_post_meta($postId, '_mh_bluesky_uri', true),
            'url' => (string) get_post_meta($postId, '_mh_bluesky_url', true),
            'message' => 'Already shared on Bluesky.',
        ];
    }

    $prepared = mh_bluesky_prepare_share($postId, $useAi);
    if (! $prepared['ok']) {
        return [
            'ok' => false,
            'body' => '',
            'text' => '',
            'uri' => '',
            'url' => '',
            'message' => $prepared['message'],
        ];
    }

    $options = mh_bluesky_options($postId);
    $post = get_post($postId);
    $result = mh_bluesky_create_post([
        'text' => $prepared['text'],
        'facets' => $prepared['facets'],
        'lang' => $options['lang'],
        'tags' => $options['tags'],
        'embed' => $post instanceof \WP_Post ? mh_bluesky_embed($post, $prepared['url'], $options) : [],
    ]);

    if (! $result['ok']) {
        return [
            'ok' => false,
            'body' => $prepared['body'],
            'text' => $prepared['text'],
            'uri' => '',
            'url' => '',
            'message' => $result['message'],
        ];
    }

    update_post_meta($postId, '_mh_bluesky_uri', sanitize_text_field($result['uri']));
    update_post_meta($postId, '_mh_bluesky_cid', sanitize_text_field($result['cid']));
    if ($result['url'] !== '') {
        update_post_meta($postId, '_mh_bluesky_url', esc_url_raw($result['url']));
    }
    update_post_meta($postId, '_mh_bluesky_body', sanitize_textarea_field($prepared['body']));
    update_post_meta($postId, '_mh_bluesky_text', sanitize_textarea_field($prepared['text']));
    update_post_meta($postId, '_mh_bluesky_shared_at', (string) time());

    // The post is live now, so later problems are warnings rather than failures.
    $warnings = mh_bluesky_after_post($postId, $result['uri'], $result['cid'], $options);

    return [
        'ok' => true,
        'body' => $prepared['body'],
        'text' => $prepared['text'],
        'uri' => $result['uri'],
        'url' => $result['url'],
        'message' => trim($prepared['message'].' '.$result['message'].' '.implode(' ', $warnings)),
    ];
}

function mh_bluesky_should_auto_share(\WP_Post $post): bool
{
    if ($post->post_type !== 'post' || $post->post_status !== 'publish') {
        return false;
    }
    if (! mh_bluesky_auto_share_enabled()) {
        return false;
    }
    if (get_post_meta($post->ID, '_mh_bluesky_uri', true)) {
        return false;
    }
    if (get_post_meta($post->ID, '_mh_devto_id', true)) {
        return false;
    }
    if (wp_is_post_revision($post->ID) || wp_is_post_autosave($post->ID)) {
        return false;
    }

    return (bool) apply_filters('mh/bluesky_should_auto_share', true, $post);
}

function mh_bluesky_queue_share(int $postId): void
{
    if (wp_next_scheduled('mh_bluesky_share_post', [$postId])) {
        return;
    }
    wp_schedule_single_event(time() + 20, 'mh_bluesky_share_post', [$postId]);
}

add_action('mh_bluesky_share_post', function (int $postId): void {
    $post = get_post($postId);
    if (! $post instanceof \WP_Post || ! mh_bluesky_should_auto_share($post)) {
        return;
    }
    mh_bluesky_share_post($postId, true, false);
});

add_action('transition_post_status', function (string $new, string $old, \WP_Post $post): void {
    if ($new !== 'publish' || $old === 'publish') {
        return;
    }
    if (! mh_bluesky_should_auto_share($post)) {
        return;
    }
    mh_bluesky_queue_share((int) $post->ID);
}, 20, 3);

/**
 * @return array{embed: string, alt: string, tags: list<string>, lang: string, replies: string, quotes: string, followup: string}
 */
function mh_bluesky_options_clean(mixed $raw): array
{
    $raw = is_array($raw) ? $raw : [];
    $str = static fn (string $key): string => is_string($raw[$key] ?? null) ? trim($raw[$key]) : '';
    $pick = static fn (string $value, array $allowed): string => in_array($value, $allowed, true) ? $value : $allowed[0];

    $tags = is_array($raw['tags'] ?? null) ? $raw['tags'] : explode(',', $str('tags'));
    $tags = array_map(static fn ($tag): string => mb_substr(sanitize_text_field(ltrim(trim((string) $tag), '#')), 0, 64, 'UTF-8'), $tags);
    $lang = strtolower($str('lang'));

    return [
        'embed' => $pick($str('embed'), ['card', 'image', 'link']),
        'alt' => sanitize_text_field($str('alt')),
        'tags' => array_slice(array_values(array_unique(array_filter($tags, static fn (string $t): bool => $t !== ''))), 0, 8),
        'lang' => preg_match('/^[a-z]{2,3}$/', $lang) === 1 ? $lang : 'en',
        'replies' => $pick($str('replies'), ['everyone', 'followers', 'following', 'mention', 'none']),
        'quotes' => $str('quotes') === '0' ? '0' : '1',
        'followup' => sanitize_textarea_field($str('followup')),
    ];
}

/**
 * @return array{embed: string, alt: string, tags: list<string>, lang: string, replies: string, quotes: string, followup: string}
 */
function mh_bluesky_options(int $postId): array
{
    return mh_bluesky_options_clean(get_post_meta($postId, MH_BLUESKY_OPTIONS_META, true));
}

/** Room for the text. Without a link card, the link shares the 300 limit. */
function mh_bluesky_text_limit(string $embed, string $url): int
{
    return $embed === 'card' ? MH_BLUESKY_POST_LIMIT : max(0, MH_BLUESKY_POST_LIMIT - mb_strlen($url, 'UTF-8') - 2);
}

/**
 * Clickable links, mentions and hashtags typed in the text. Positions are bytes.
 *
 * @return list<array<string, mixed>>
 */
function mh_bluesky_facets(string $text): array
{
    $patterns = [
        'link' => '~(?<![^\s(])(https?://[^\s<>]+[^\s<>.,;:!?)\]])~u',
        'mention' => '~(?<![^\s(])(@[a-z0-9](?:[a-z0-9-]*[a-z0-9])?(?:\.[a-z0-9](?:[a-z0-9-]*[a-z0-9])?)+)~iu',
        'tag' => '~(?<![^\s(])(#\p{L}[\p{L}\p{N}_]{0,63})~u',
    ];
    $facets = [];
    foreach ($patterns as $type => $pattern) {
        preg_match_all($pattern, $text, $found, PREG_OFFSET_CAPTURE);
        foreach ($found[1] as [$value, $start]) {
            if ($type === 'link') {
                $feature = ['$type' => 'app.bsky.richtext.facet#link', 'uri' => $value];
            } elseif ($type === 'tag') {
                $feature = ['$type' => 'app.bsky.richtext.facet#tag', 'tag' => substr($value, 1)];
            } else {
                $did = mh_bluesky_handle_did(substr($value, 1));
                if ($did === '') {
                    continue;
                }
                $feature = ['$type' => 'app.bsky.richtext.facet#mention', 'did' => $did];
            }
            $facets[] = ['index' => ['byteStart' => $start, 'byteEnd' => $start + strlen($value)], 'features' => [$feature]];
        }
    }

    return $facets;
}

function mh_bluesky_handle_did(string $handle): string
{
    $res = wp_remote_get('https://public.api.bsky.app/xrpc/com.atproto.identity.resolveHandle?handle='.rawurlencode($handle), ['timeout' => 8]);
    if (is_wp_error($res) || (int) wp_remote_retrieve_response_code($res) !== 200) {
        return '';
    }
    $body = json_decode((string) wp_remote_retrieve_body($res), true);

    return is_array($body) ? (string) ($body['did'] ?? '') : '';
}

/**
 * Text and facets for the main post. A link card carries the link itself.
 *
 * @return array{text: string, facets: list<array<string, mixed>>}
 */
function mh_bluesky_payload(string $body, string $url, string $embed): array
{
    $body = mh_bluesky_trim_text($body, mh_bluesky_text_limit($embed, $url));
    $text = $embed === 'card' ? $body : mh_bluesky_with_link($body, $url)['text'];

    return ['text' => $text, 'facets' => mh_bluesky_facets($text)];
}

/**
 * Signed-in call to the account's server. Retries once on an expired session.
 *
 * @return array{ok: bool, data: array<string, mixed>, message: string}
 */
function mh_bluesky_api(string $method, string $body, string $type = 'application/json', bool $retry = true): array
{
    $session = mh_bluesky_session(! $retry);
    if ($session === null) {
        return ['ok' => false, 'data' => [], 'message' => __('Could not sign in to Bluesky.', 'sage')];
    }
    $res = wp_remote_post(mh_bluesky_pds_url().'/xrpc/'.$method, [
        'timeout' => 30,
        'headers' => [
            'Authorization' => 'Bearer '.$session['accessJwt'],
            'Content-Type' => $type,
            'User-Agent' => 'matthummel.com',
        ],
        'body' => $body,
    ]);
    if (is_wp_error($res)) {
        return ['ok' => false, 'data' => [], 'message' => $res->get_error_message()];
    }
    $code = (int) wp_remote_retrieve_response_code($res);
    $data = json_decode((string) wp_remote_retrieve_body($res), true);
    $data = is_array($data) ? $data : [];
    if ($retry && ($code === 401 || ($data['error'] ?? '') === 'ExpiredToken')) {
        delete_transient('mh_bluesky_session_v1');

        return mh_bluesky_api($method, $body, $type, false);
    }
    $ok = $code >= 200 && $code < 300;

    return ['ok' => $ok, 'data' => $data, 'message' => $ok ? '' : sanitize_text_field((string) ($data['message'] ?? 'HTTP '.$code))];
}

/**
 * Upload the featured image, using the largest copy under Bluesky's size limit.
 *
 * @return array{blob: array<string, mixed>, width: int, height: int, alt: string}|null
 */
function mh_bluesky_upload_image(int $postId, int $maxBytes): ?array
{
    $id = (int) get_post_thumbnail_id($postId);
    if ($id === 0) {
        return null;
    }
    $original = (string) get_attached_file($id);
    // 'full' is the original: small images have no smaller copies.
    foreach (['large', 'medium_large', 'medium', 'full'] as $size) {
        if ($size === 'full') {
            $meta = wp_get_attachment_metadata($id);
            $info = is_array($meta) ? ['width' => $meta['width'] ?? 0, 'height' => $meta['height'] ?? 0] : false;
            $path = $info ? $original : '';
        } else {
            $info = image_get_intermediate_size($id, $size);
            $path = $info ? path_join(dirname($original), wp_basename((string) $info['file'])) : '';
        }
        if ($path === '' || ! is_readable($path) || filesize($path) > $maxBytes) {
            continue;
        }
        $mime = (string) wp_check_filetype($path)['type'];
        $upload = mh_bluesky_api('com.atproto.repo.uploadBlob', (string) file_get_contents($path), $mime);
        if (! $upload['ok'] || empty($upload['data']['blob'])) {
            return null;
        }

        return [
            'blob' => (array) $upload['data']['blob'],
            'width' => (int) $info['width'],
            'height' => (int) $info['height'],
            'alt' => (string) get_post_meta($id, '_wp_attachment_image_alt', true),
        ];
    }

    return null;
}

/**
 * Link card or attached image for the main post.
 *
 * @param  array<string, mixed>  $options
 * @return array<string, mixed>
 */
function mh_bluesky_embed(\WP_Post $post, string $url, array $options): array
{
    $title = html_entity_decode(get_the_title($post), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    if ($options['embed'] === 'card') {
        $excerpt = has_excerpt($post) ? get_the_excerpt($post) : wp_trim_words(wp_strip_all_tags(strip_shortcodes((string) $post->post_content)), 30);
        $external = [
            'uri' => $url,
            'title' => $title,
            'description' => html_entity_decode(wp_strip_all_tags($excerpt), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
        ];
        $image = mh_bluesky_upload_image((int) $post->ID, 1000000);
        if ($image !== null) {
            $external['thumb'] = $image['blob'];
        }

        return ['$type' => 'app.bsky.embed.external', 'external' => $external];
    }
    if ($options['embed'] === 'image') {
        $image = mh_bluesky_upload_image((int) $post->ID, 2000000);
        if ($image !== null) {
            $alt = $options['alt'] !== '' ? $options['alt'] : ($image['alt'] !== '' ? $image['alt'] : $title);

            return ['$type' => 'app.bsky.embed.images', 'images' => [[
                'image' => $image['blob'],
                'alt' => $alt,
                'aspectRatio' => ['width' => $image['width'], 'height' => $image['height']],
            ]]];
        }
    }

    return [];
}

/**
 * Reply limits, quote setting and follow-up reply for a new post.
 *
 * @param  array<string, mixed>  $options
 * @return list<string> Warnings for anything that did not apply.
 */
function mh_bluesky_after_post(int $postId, string $uri, string $cid, array $options): array
{
    // A repost must not inherit the earlier post's reply.
    delete_post_meta($postId, '_mh_bluesky_followup_uri');

    $session = mh_bluesky_session();
    if ($session === null) {
        return [];
    }
    $now = gmdate('Y-m-d\TH:i:s\Z');
    $rkey = basename($uri);
    $create = static function (string $collection, array $record, string $key = '') use ($session): array {
        $body = ['repo' => $session['did'], 'collection' => $collection, 'record' => ['$type' => $collection] + $record];
        if ($key !== '') {
            $body['rkey'] = $key;
        }

        return mh_bluesky_api('com.atproto.repo.createRecord', (string) wp_json_encode($body));
    };
    $warnings = [];

    if ($options['replies'] !== 'everyone') {
        $rules = [
            'followers' => [['$type' => 'app.bsky.feed.threadgate#followerRule']],
            'following' => [['$type' => 'app.bsky.feed.threadgate#followingRule']],
            'mention' => [['$type' => 'app.bsky.feed.threadgate#mentionRule']],
            'none' => [],
        ][$options['replies']];
        if (! $create('app.bsky.feed.threadgate', ['post' => $uri, 'allow' => $rules, 'createdAt' => $now], $rkey)['ok']) {
            $warnings[] = __('The reply limit was not applied.', 'sage');
        }
    }
    if ($options['quotes'] === '0') {
        $record = ['post' => $uri, 'embeddingRules' => [['$type' => 'app.bsky.feed.postgate#disableRule']], 'createdAt' => $now];
        if (! $create('app.bsky.feed.postgate', $record, $rkey)['ok']) {
            $warnings[] = __('Quoting was not turned off.', 'sage');
        }
    }
    if ($options['followup'] !== '') {
        $text = mh_bluesky_trim_text($options['followup'], MH_BLUESKY_POST_LIMIT);
        $ref = ['uri' => $uri, 'cid' => $cid];
        $record = ['text' => $text, 'createdAt' => $now, 'langs' => [$options['lang']], 'reply' => ['root' => $ref, 'parent' => $ref]];
        $facets = mh_bluesky_facets($text);
        if ($facets !== []) {
            $record['facets'] = $facets;
        }
        $reply = $create('app.bsky.feed.post', $record);
        if ($reply['ok']) {
            update_post_meta($postId, '_mh_bluesky_followup_uri', sanitize_text_field((string) ($reply['data']['uri'] ?? '')));
        } else {
            $warnings[] = __('The follow-up reply was not posted.', 'sage');
        }
    }

    return $warnings;
}

/** @return array{ok: bool, message: string} */
function mh_bluesky_delete_share(int $postId): array
{
    $uri = (string) get_post_meta($postId, '_mh_bluesky_uri', true);
    $session = mh_bluesky_session();
    if ($uri === '' || $session === null) {
        return ['ok' => false, 'message' => __('There is no Bluesky post to delete.', 'sage')];
    }
    $delete = static fn (string $collection, string $rkey): array => mh_bluesky_api(
        'com.atproto.repo.deleteRecord',
        (string) wp_json_encode(['repo' => $session['did'], 'collection' => $collection, 'rkey' => $rkey])
    );
    // Reply first: if it fails, everything stays recorded and can be retried.
    $followup = (string) get_post_meta($postId, '_mh_bluesky_followup_uri', true);
    if ($followup !== '') {
        $reply = $delete('app.bsky.feed.post', basename($followup));
        if (! $reply['ok']) {
            return ['ok' => false, 'message' => $reply['message']];
        }
        delete_post_meta($postId, '_mh_bluesky_followup_uri');
    }
    $result = $delete('app.bsky.feed.post', basename($uri));
    if (! $result['ok']) {
        return ['ok' => false, 'message' => $result['message']];
    }
    $delete('app.bsky.feed.threadgate', basename($uri));
    $delete('app.bsky.feed.postgate', basename($uri));
    foreach (['uri', 'cid', 'url', 'body', 'text', 'shared_at'] as $key) {
        delete_post_meta($postId, '_mh_bluesky_'.$key);
    }

    return ['ok' => true, 'message' => __('Deleted from Bluesky.', 'sage')];
}

/** @return array{ok: bool, message: string} */
function mh_bluesky_stats(int $postId): array
{
    $uri = (string) get_post_meta($postId, '_mh_bluesky_uri', true);
    $res = $uri === '' ? null : wp_remote_get('https://public.api.bsky.app/xrpc/app.bsky.feed.getPosts?uris='.rawurlencode($uri), ['timeout' => 10]);
    $body = $res === null || is_wp_error($res) ? null : json_decode((string) wp_remote_retrieve_body($res), true);
    $post = is_array($body) ? ($body['posts'][0] ?? null) : null;
    if (! is_array($post)) {
        return ['ok' => false, 'message' => __('Could not load numbers for this post.', 'sage')];
    }

    return ['ok' => true, 'message' => sprintf(
        /* translators: 1: likes, 2: reposts, 3: replies, 4: quotes. */
        __('Likes %1$d, reposts %2$d, replies %3$d, quotes %4$d.', 'sage'),
        (int) ($post['likeCount'] ?? 0),
        (int) ($post['repostCount'] ?? 0),
        (int) ($post['replyCount'] ?? 0),
        (int) ($post['quoteCount'] ?? 0)
    )];
}

/** Post options inside the Bluesky card. No name attributes: they autosave. */
function mh_bluesky_options_html(int $postId): string
{
    $chosen = mh_bluesky_options($postId);
    $select = static function (string $key, string $label, array $choices) use ($chosen): string {
        $html = '<label><span>'.esc_html($label).'</span><select data-mh-bsky="'.esc_attr($key).'">';
        foreach ($choices as $value => $text) {
            $html .= '<option value="'.esc_attr((string) $value).'"'.selected($chosen[$key], (string) $value, false).'>'.esc_html($text).'</option>';
        }

        return $html.'</select></label>';
    };
    $input = static fn (string $key, string $label, string $value, string $hint): string => '<label><span>'.esc_html($label).'</span>'
        .'<input type="text" data-mh-bsky="'.esc_attr($key).'" value="'.esc_attr($value).'" placeholder="'.esc_attr($hint).'"></label>';

    return '<details class="mh-social__bsky" open><summary>'.esc_html__('Bluesky post options', 'sage').'</summary>'
        .$select('embed', __('Attach', 'sage'), ['card' => __('Link card with image', 'sage'), 'image' => __('Featured image and link', 'sage'), 'link' => __('Link only', 'sage')])
        .$input('alt', __('Image alt text', 'sage'), $chosen['alt'], __('Uses the image alt text if empty', 'sage'))
        .$select('replies', __('Who can reply', 'sage'), ['everyone' => __('Everyone', 'sage'), 'followers' => __('My followers', 'sage'), 'following' => __('People I follow', 'sage'), 'mention' => __('People I mention', 'sage'), 'none' => __('Nobody', 'sage')])
        .$input('tags', __('Topic tags (not shown in the text)', 'sage'), implode(', ', $chosen['tags']), __('wordpress, webdev', 'sage'))
        .$input('lang', __('Language code', 'sage'), $chosen['lang'], 'en')
        .'<label class="mh-social__bsky-check"><input type="checkbox" data-mh-bsky="quotes"'.checked($chosen['quotes'], '1', false).'> '.esc_html__('Allow quote posts', 'sage').'</label>'
        .'<label><span>'.esc_html__('Follow-up reply (optional)', 'sage').'</span><textarea data-mh-bsky="followup" rows="2" maxlength="300">'.esc_textarea($chosen['followup']).'</textarea></label>'
        .'</details>';
}

/**
 * Editor UI lives in social-share.php (unified Social share box).
 * AJAX handlers below stay here for Post to Bluesky / preview.
 */
function mh_bluesky_ajax_guard(): int
{
    if (! current_user_can('edit_posts')) {
        wp_send_json_error(['message' => 'Forbidden'], 403);
    }
    check_ajax_referer('mh_bluesky_share', 'nonce');
    $postId = (int) ($_POST['post_id'] ?? 0);
    if ($postId <= 0 || ! current_user_can('edit_post', $postId)) {
        wp_send_json_error(['message' => 'Invalid post'], 400);
    }

    if (isset($_POST['custom_text'])) {
        $custom = sanitize_textarea_field(wp_unslash($_POST['custom_text']));
        if ($custom === '') {
            delete_post_meta($postId, '_mh_bluesky_custom_text');
        } else {
            update_post_meta($postId, '_mh_bluesky_custom_text', $custom);
        }
    }

    return $postId;
}

add_action('wp_ajax_mh_bluesky_preview', function (): void {
    $postId = mh_bluesky_ajax_guard();
    $useAi = ! empty($_POST['use_ai']);
    $prepared = mh_bluesky_prepare_share($postId, $useAi);
    if (! $prepared['ok']) {
        wp_send_json_error(['message' => $prepared['message']]);
    }
    wp_send_json_success([
        'body' => $prepared['body'],
        'text' => $prepared['text'],
        'message' => $prepared['message'],
    ]);
});

add_action('wp_ajax_mh_bluesky_share', function (): void {
    $postId = mh_bluesky_ajax_guard();
    $useAi = ! empty($_POST['use_ai']);
    $result = mh_bluesky_share_post($postId, $useAi, true);
    if (! $result['ok']) {
        wp_send_json_error([
            'message' => $result['message'],
            'text' => $result['text'],
        ]);
    }
    wp_send_json_success($result);
});

if (defined('WP_CLI') && WP_CLI) {
    \WP_CLI::add_command('mh bluesky-share', function ($args, $assoc): void {
        $postId = (int) ($args[0] ?? 0);
        if ($postId <= 0) {
            \WP_CLI::error('Usage: wp mh bluesky-share <post_id> [--dry-run] [--skip-ai] [--force]');
        }
        $dry = isset($assoc['dry-run']);
        $useAi = ! isset($assoc['skip-ai']);
        $force = isset($assoc['force']);

        $prepared = mh_bluesky_prepare_share($postId, $useAi);
        if (! $prepared['ok']) {
            \WP_CLI::error($prepared['message']);
        }

        \WP_CLI::line('Body: '.$prepared['body']);
        \WP_CLI::line('Full post:');
        \WP_CLI::line($prepared['text']);

        if ($dry) {
            \WP_CLI::success('Dry run — not posted.');

            return;
        }

        $result = mh_bluesky_share_post($postId, $useAi, $force);
        if (! $result['ok']) {
            \WP_CLI::error($result['message']);
        }
        \WP_CLI::success($result['message'].($result['url'] !== '' ? ' '.$result['url'] : ''));
    }, [
        'shortdesc' => 'Share a journal post on Bluesky (AI summary + link).',
        'synopsis' => [
            ['type' => 'positional', 'name' => 'post_id', 'optional' => false],
            ['type' => 'flag', 'name' => 'dry-run', 'optional' => true, 'description' => 'Preview text only; do not post.'],
            ['type' => 'flag', 'name' => 'skip-ai', 'optional' => true],
            ['type' => 'flag', 'name' => 'force', 'optional' => true, 'description' => 'Post even if already shared.'],
        ],
    ]);
}
