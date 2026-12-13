# GTM: `random_post_click`

The 404 page has a **Surprise me** link (3.73.0) to the WordPress 7.2 `/?random` endpoint. It shows only when core has random redirects turned on.

```html
<a href="/?random" rel="nofollow" data-track="random_post_click" data-track-category="error_404">
```

Container: GTM-5H3KSG9X. Reference export: `matthummel-gtm-container.json` (a snapshot; check the live container before you add anything).

## What the theme does and does not do

- Every trigger in the export is a **Custom Event**, which fires on a `dataLayer.push`.
- `resources/js/track.js` has no listener for `data-track`. The attributes on this link push nothing by themselves, so GTM has to watch the click.
- If the live container already has a click trigger for `[data-track]`, you only need the GA4 tag.

## Option 1: GTM only, no deploy (recommended)

1. **Built-in variables.** Variables → Configure. Turn on Click Element, Click URL and Click Text.
2. **Category variable.** New variable, type Custom JavaScript, named `JS - data-track-category`:
   ```js
   function () {
     var el = {{Click Element}};
     var a = el && el.closest ? el.closest('[data-track]') : null;
     return a ? a.getAttribute('data-track-category') : undefined;
   }
   ```
3. **Trigger.** New trigger named `CL - random_post_click`.
   - Type: Click – Just Links. Leave "Wait for tags" off and "Check validation" on.
   - Fires on: Some Link Clicks, where Click Element matches CSS selector `[data-track="random_post_click"]`.
4. **Tag.** New tag named `GA4 - random_post_click`, set up like the other `GA4 - …` event tags.
   - Type: Google Analytics: GA4 Event.
   - Measurement ID override: `{{GA4 Measurement ID}}`.
   - Event name: `random_post_click`.
   - Event parameters: `link_url` = `{{Click URL}}`, `click_category` = `{{JS - data-track-category}}`.
   - Trigger: `CL - random_post_click`.
5. **Test.** Click Preview and open a missing URL such as `matthummel.com/nope-test`. Click **Surprise me**. Confirm the Link Click event appears in Tag Assistant and the tag fires once. Check GA4 DebugView.
6. **Consent.** The container uses Consent Mode v2 with denied defaults. Confirm the tag fires only after analytics consent is granted.
7. **Publish.** Submit the workspace with a version name such as `random_post_click`.

## Option 2: match the existing pattern

All other events are Custom Event triggers fed by `trackEvent()` in `track.js`. Add a click listener scoped to this one event that calls `trackEvent('random_post_click', { click_category: 'error_404' })`, then use a `CE - random_post_click` trigger. This needs a theme release. Do not make the listener cover every `[data-track]` element, or existing events could be counted twice.

## GA4

The event appears under Reports → Engagement → Events after about a day. Register `click_category` as a custom dimension only if you want to report on it.

## Naming

Event and parameter names are `snake_case`, per `.claude/rules/gtm-ga4-analytics.md`. `random_post_click` is not in the standard event list in that file.
