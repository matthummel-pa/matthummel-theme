<?php

/**
 * Matt's writing rules for social drafts: per-card filters, the prompt the AI
 * gets, and the word lists the editor box checks each draft against.
 */

namespace App;

if (! defined('ABSPATH')) {
    exit;
}

const MH_SOCIAL_FILTERS_META = '_mh_social_filters';

/**
 * Cards that write copy. DEV.to is left out: its button builds a checklist.
 *
 * @return list<string>
 */
function mh_social_filter_networks(): array
{
    return ['bluesky', 'facebook', 'linkedin', 'reddit'];
}

/**
 * Filter menus. Reader takes any number of picks; in the others the first is the default.
 *
 * @return array<string, array{label: string, choices: array<string, array<int, string>>}>
 */
function mh_social_filter_options(): array
{
    return [
        'reader' => [
            'label' => __('Reader', 'sage'),
            'choices' => [
                'owner' => [__('Shop owner', 'sage'), 'a busy small business owner. Skip jargon, and explain any technical term you must use.', 'shop owners'],
                'developer' => [__('Developer', 'sage'), 'a WordPress developer. Keep exact function, hook, file and version names.', 'developers'],
                'agency' => [__('Agency', 'sage'), 'a marketing or design agency that hands off WordPress work. Focus on delivery and what their client can run.', 'agencies'],
                'recruiter' => [__('Recruiter', 'sage'), 'a recruiter or hiring manager. Show how I work and what I can build.', 'recruiters'],
            ],
        ],
        'angle' => [
            'label' => __('Angle', 'sage'),
            'choices' => [
                'takeaway' => [__('Takeaway', 'sage'), 'Open with the main finding or answer.'],
                'problem' => [__('Problem first', 'sage'), 'Open with the problem the reader has, then what the article helps them do.'],
                'steps' => [__('How-to', 'sage'), 'Open with the task, then say what the reader will be able to do.'],
                'question' => [__('Discussion', 'sage'), 'Share one opinion from the article, then ask one real question.'],
            ],
        ],
        'length' => [
            'label' => __('Length', 'sage'),
            'choices' => [
                'standard' => [__('Standard', 'sage'), '2 to 4 short sentences.'],
                'short' => [__('Short', 'sage'), '1 to 2 sentences.'],
            ],
        ],
    ];
}

/**
 * Drop anything that is not a known filter value.
 *
 * @return array{reader: list<string>, angle: string, length: string}
 */
function mh_social_filters_clean(mixed $raw): array
{
    $raw = is_array($raw) ? $raw : [];
    $options = mh_social_filter_options();
    $pick = static function (string $key) use ($raw, $options): string {
        $value = is_string($raw[$key] ?? null) ? $raw[$key] : '';

        return isset($options[$key]['choices'][$value]) ? $value : (string) array_key_first($options[$key]['choices']);
    };
    // Kept in menu order. A single saved value from 3.77.0 counts as nothing picked.
    $reader = array_values(array_intersect(array_keys($options['reader']['choices']), is_array($raw['reader'] ?? null) ? $raw['reader'] : []));

    return ['reader' => $reader, 'angle' => $pick('angle'), 'length' => $pick('length')];
}

/**
 * Saved choices for one card on one post.
 *
 * @return array{reader: list<string>, angle: string, length: string}
 */
function mh_social_filters_for(int $postId, string $network): array
{
    return mh_social_filters_clean(get_post_meta($postId, MH_SOCIAL_FILTERS_META.'_'.$network, true));
}

function mh_social_filters_save(int $postId, string $network, mixed $raw): void
{
    if (! in_array($network, mh_social_filter_networks(), true)) {
        return;
    }
    update_post_meta($postId, MH_SOCIAL_FILTERS_META.'_'.$network, mh_social_filters_clean($raw));
}

/** The writing rules every social prompt carries. */
function mh_social_voice_rules(): string
{
    return "Writing rules:\n"
        ."- First person singular (I, my), never \"we\". Address the reader as \"you\".\n"
        ."- Plain words a grade 6 to 8 reader understands. Short sentences, none over 25 words. Use contractions.\n"
        ."- Specific over impressive. No superlatives, hype or sales pitch. Never state a price or discount.\n"
        ."- Use only facts from the title and summary. Never invent experience, numbers, results or quotes.\n"
        ."- No em dashes, emojis, exclamation marks or hashtags.\n"
        ."- No \"it's not X, it's Y\" sentences. No opening that just announces or restates the title.\n"
        .'- Never use: '.implode(', ', mh_social_banned_phrases()).".\n";
}

/** Voice rules plus this card's saved filter choices, ready to add to a prompt. */
function mh_social_rules_prompt(int $postId, string $network): string
{
    $options = mh_social_filter_options();
    $chosen = mh_social_filters_for($postId, $network);

    return mh_social_voice_rules()
        .'Reader: '.implode(' Also ', array_map(static fn (string $r): string => $options['reader']['choices'][$r][1], $chosen['reader'] ?: ['owner']))."\n"
        ."Do not open by naming who the post is for. That line is added separately.\n"
        .'Angle: '.$options['angle']['choices'][$chosen['angle']][1]."\n"
        .'Length: '.$options['length']['choices'][$chosen['length']][1]."\n";
}

/**
 * Words and phrases to cut on sight.
 *
 * @return list<string>
 */
function mh_social_banned_phrases(): array
{
    return [
        'delve', 'leverage', 'utilize', 'robust', 'seamless', 'crucial', 'vital', 'landscape', 'realm', 'tapestry',
        'unlock', 'unleash', 'elevate', 'empower', 'harness', 'foster', 'streamline', 'game-changer', 'cutting-edge',
        'revolutionize', 'testament', 'comprehensive guide', "in today's digital world", 'fast-paced world',
        "it's important to note", "it's worth noting", 'when it comes to', 'at its core', 'at the end of the day',
        "let's dive in", 'in conclusion', 'ultimately', 'moreover', 'furthermore', 'additionally',
        'best-in-class', 'world-class', 'amazing', 'ultimate', "don't miss", 'act now', 'limited time',
    ];
}

/**
 * Rewrite a draft the way the editor asked, still inside the writing rules.
 *
 * @return array{ok: bool, body: string, message: string}
 */
function mh_social_revise_draft(int $postId, string $network, string $draft, string $instruction): array
{
    $fail = static fn (string $message): array => ['ok' => false, 'body' => '', 'message' => $message];
    $post = get_post($postId);
    if (! $post instanceof \WP_Post || ! in_array($network, mh_social_filter_networks(), true)) {
        return $fail(__('Nothing to revise here.', 'sage'));
    }
    if (trim($draft) === '' || trim($instruction) === '') {
        return $fail(__('Add a draft and say what to change.', 'sage'));
    }
    if (! mh_social_ai_available()) {
        return $fail(__('Revisions need an AI key. Add one under Appearance, then Social & AI.', 'sage'));
    }

    $max = [
        'bluesky' => MH_BLUESKY_TEXT_MAX,
        'facebook' => MH_SOCIAL_FACEBOOK_MAX,
        'linkedin' => MH_SOCIAL_LINKEDIN_MAX,
        'reddit' => MH_SOCIAL_REDDIT_BODY_MAX,
    ][$network] - mb_strlen(mh_social_audience_line($postId, $network), 'UTF-8') - 1;
    $prompt = mh_social_rules_prompt($postId, $network)
        ."\nRevise the draft below. Make the requested change and keep the rest. Keep any URL exactly as it is.\n"
        ."Max {$max} characters. Return only the revised post, with no quotes or labels.\n\n"
        .'Article title: '.get_the_title($post)."\n"
        .'Article summary: '.mh_social_post_excerpt($post, 40)."\n\n"
        ."Requested change: {$instruction}\n\nDraft:\n{$draft}";

    $text = mh_social_ai_complete('You edit social posts for a WordPress developer journal.', $prompt, 900);
    $text = trim((string) $text, " \t\n\r\0\x0B\"'");
    if ($text === '') {
        return $fail(mh_social_ai_last_error() ?: __('The AI did not return a draft. Try again.', 'sage'));
    }

    return ['ok' => true, 'body' => sanitize_textarea_field(mh_social_fit($text, $max)), 'message' => ''];
}

/**
 * Shorten only the prose that is over the limit. Paragraph breaks and URLs survive.
 */
function mh_social_fit(string $text, int $max): string
{
    preg_match_all('~https?://\S+~u', $text, $found);
    $prose = trim((string) preg_replace('~[ \t]*https?://\S+~u', '', $text));
    if (mb_strlen($prose, 'UTF-8') <= $max) {
        return trim($text);
    }
    $cut = mb_substr($prose, 0, $max - 1, 'UTF-8');
    $cut = preg_replace('/\s+\S*$/u', '', $cut) ?? $cut;

    return implode("\n\n", array_merge([rtrim($cut, ".,;:!? \t\r\n").'…'], array_unique($found[0])));
}

/** Rules check, preview and revision box for one card. Empty for DEV.to. */
function mh_social_review_html(string $network): string
{
    if (! in_array($network, mh_social_filter_networks(), true)) {
        return '';
    }
    $net = esc_attr($network);
    $card = in_array($network, ['bluesky', 'facebook', 'linkedin'], true)
        ? '<div class="mh-social__preview-card"><img src="" alt="" hidden><span></span></div>'
        : '';

    return '<div class="mh-social__check" data-check-for="'.$net.'" hidden></div>'
        .'<div class="mh-social__preview" data-preview-for="'.$net.'">'
        .'<label class="mh-social__preview-label" for="mh-social-preview-'.$net.'">'.esc_html__('Post preview (what gets posted)', 'sage').'</label>'
        // No name attribute: this box is read-only and is not saved.
        .'<textarea id="mh-social-preview-'.$net.'" class="widefat mh-social__preview-text" rows="6" readonly placeholder="'.esc_attr__('Click Generate to see the post here.', 'sage').'"></textarea>'
        .$card.'</div>'
        .'<div class="mh-social__revise">'
        .'<label><span>'.esc_html__('Revision request', 'sage').'</span>'
        .'<input type="text" data-mh-revise="'.$net.'" maxlength="300" placeholder="'.esc_attr__('Example: shorter, and lead with the problem', 'sage').'"></label>'
        .'<button type="button" class="button mh-social__btn" data-mh-act="revise" data-network="'.$net.'">'.esc_html__('Revise', 'sage').'</button>'
        .'<button type="button" class="button-link" data-mh-act="undo" data-network="'.$net.'" hidden>'.esc_html__('Undo', 'sage').'</button>'
        .'</div>';
}

/** "For shop owners and agencies:", or empty. Reddit has its subreddit instead. */
function mh_social_audience_line(int $postId, string $network): string
{
    if ($network === 'reddit') {
        return '';
    }
    $choices = mh_social_filter_options()['reader']['choices'];
    $names = array_map(static fn (string $r): string => $choices[$r][2], mh_social_filters_for($postId, $network)['reader']);
    if ($names === []) {
        return '';
    }
    $last = array_pop($names);
    $list = $names === [] ? $last : implode(', ', $names).(count($names) > 1 ? ',' : '').' and '.$last;

    return 'For '.$list.':';
}

/** Filter menus for one card. */
function mh_social_filters_html(int $postId, string $network): string
{
    if (! in_array($network, mh_social_filter_networks(), true)) {
        return '';
    }
    $chosen = mh_social_filters_for($postId, $network);
    $html = '<fieldset class="mh-social__filters"><legend class="screen-reader-text">'.esc_html__('Draft filters', 'sage').'</legend>';
    foreach (mh_social_filter_options() as $key => $option) {
        // No name attribute: choices are saved on Generate, not with the post form.
        if ($key === 'reader') {
            $html .= '<div class="mh-social__readers" role="group" aria-label="'.esc_attr__('Who it is for', 'sage').'"><span>'.esc_html__('Who it is for', 'sage').'</span>';
            foreach ($option['choices'] as $value => [$label, , $plural]) {
                $html .= '<label class="mh-social__reader"><input type="checkbox" data-mh-reader value="'.esc_attr($value).'" data-plural="'.esc_attr($plural).'"'.checked(in_array($value, $chosen['reader'], true), true, false).'> '.esc_html($label).'</label>';
            }
            $html .= '</div>';

            continue;
        }
        $html .= '<label class="mh-social__filter"><span>'.esc_html($option['label']).'</span><select data-mh-filter="'.esc_attr($key).'">';
        foreach ($option['choices'] as $value => [$label]) {
            $html .= '<option value="'.esc_attr($value).'"'.selected($chosen[$key], $value, false).'>'.esc_html($label).'</option>';
        }
        $html .= '</select></label>';
    }

    return $html.'</fieldset>';
}

/** Markup tags the filter menus use, for wp_kses(). */
function mh_social_filters_allowed_html(): array
{
    return [
        'fieldset' => ['class' => true],
        'legend' => ['class' => true],
        'label' => ['class' => true],
        'div' => ['class' => true, 'role' => true, 'aria-label' => true],
        'input' => ['type' => true, 'data-mh-reader' => true, 'value' => true, 'data-plural' => true, 'checked' => true],
        'span' => [],
        'select' => ['data-mh-filter' => true],
        'option' => ['value' => true, 'selected' => true],
    ];
}

/** Browser side of the rules check. Flags only; it never rewrites a draft. */
function mh_social_rules_script(): string
{
    return <<<'JS'
window.mhSocialCheck = function (text, banned) {
  const clean = String(text || '').replace(/https?:\/\/\S+/g, ' ').replace(/[‘’]/g, "'").trim()
  if (!clean) return []
  const low = clean.toLowerCase()
  const issues = []
  const hits = (banned || []).filter(function (p) {
    const safe = p.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')
    return new RegExp('(^|[^a-z])' + safe + '(s|d|ed)?($|[^a-z])').test(low)
  })
  if (hits.length) issues.push('Cut: ' + hits.join(', '))
  if (clean.indexOf('—') !== -1) issues.push('Replace the em dash with a period or comma')
  if (clean.indexOf('!') !== -1) issues.push('Remove exclamation marks')
  if (/\p{Extended_Pictographic}/u.test(clean.replace(/[©®™]/g, ''))) issues.push('Remove emojis')
  if (/(^|\s)#[a-z][\w-]*/i.test(clean)) issues.push('Remove hashtags')
  if (/(^|[^a-z])(we|we're|we've|we'll|our|ours)($|[^a-z'])/.test(low)) issues.push('Write as "I", not "we"')
  if (/\b(it's|it is|this is|that's) not\b[^.?]{0,60}[,;.]\s*(it's|it is|but)\b/.test(low)) issues.push('State the point directly instead of "not X, it\'s Y"')
  if (/[$€£]\s?\d|\d+\s?% off/.test(low)) issues.push('Check the price or discount before posting')
  const long = clean.split(/[.?!]+(?:\s+|$)|\n+/).filter(function (s) { return s.trim().split(/\s+/).filter(Boolean).length > 25 }).length
  if (long) issues.push(long + (long === 1 ? ' sentence is' : ' sentences are') + ' over 25 words')
  return issues
};
JS;
}
