# Install the theme in WordPress

**Live by default (Matt, 22 Nov 2026).** Steps run on **[matthummel.com](https://matthummel.com)** after a PR merges and its checks pass. The Hostinger staging copy ("hummel-dev", `matthummel-com-623249.hostingersite.com`) still exists but is not used unless Matt asks. Check that a recent backup exists before a theme install.

Do this **after** files are on the server (Update Theme in wp-admin, or a manual upload).

## 0. PHP 8.3+ on Hostinger (required)

Sage fatals on 8.2. In Hostinger hPanel, set the site to **PHP 8.3** or newer. Then purge LiteSpeed cache.

Theme folder is `wp-content/themes/matthummel/` on both sites.

## 1. Folder name

The theme directory must be `matthummel`:

```text
wp-content/themes/matthummel/
  style.css
  functions.php
  vendor/
  public/build/manifest.json
  …
```

Vite looks for assets at `/wp-content/themes/matthummel/public/build/`. A different folder name 404s CSS/JS.

## 2. Built files must be present

The deploy Action builds these. If you copied git only, run on a machine with Node 22 and PHP 8.3:

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
```

Then upload everything **except** `node_modules`.

If you see `Vite manifest not found`, the build step did not run.

## 3. Activate

**wp-admin:** Appearance → Themes → **Matt Hummel** → Activate.

**WP-CLI:**

```bash
wp theme activate matthummel
wp acorn view:clear
wp rewrite flush
```

Optional after deploy: `wp acorn optimize`.

## 4. Pages and menu

On first activation, `mh_seed_portfolio_pages()` creates Home, About, Work (`/projects/`), Services, Code, Contact, Now, and Journal (`/blog/` as the posts page), plus a Primary menu. It does **not** delete posts or categories.

If pages already exist from an earlier seed (`mh_portfolio_seeded_v2`), they are left as-is.

To use a different headshot: Appearance → Customize → Profile photo. Leave it empty to use your GitHub profile photo (then the bundled `resources/images/matt-hummel.jpg` if GitHub is unreachable).

## 5. Edit page copy

Page copy lives in the block editor, edited on the live site. Theme blocks in `resources/blocks/` own the layout. Core blocks inside them own the words. A wording change is an edit in wp-admin, not a pull request, unless it seeds a page, changes a block's default template, or fixes a UI label.

Pages that are not converted yet still have a **Page content (theme)** box. Leave a field blank to keep the built-in default. Repeaters restore the built-in list if you remove every row. `app/page-fields.php` is frozen: do not add keys or new `\App\field()` calls. See `.claude/rules/content.md`.

## 6. Fallback

Keep a default theme (Twenty Twenty-Five) installed so WordPress has a fallback.

## 7. Later deploys

Theme updates go to **matthummel.com** once the PR is merged and its checks pass. Never edit theme files on the server.

1. Merge to `main`. The `Deploy Roots Production Ecosystem` run publishes the `theme-latest` zip.
2. Appearance → **Update Theme** → **Install latest zip from GitHub** (token setup is one-time, see `docs/sage/deployment.md`). The notice shows the installed commit.
3. Purge caches: LiteSpeed Cache on the site, and Hostinger's cache (hPanel → **Clear cache**, or the Hostinger API `agency-hosting_cache_clear-website`). WP-CLI cannot reach the Hostinger layer.
4. Check `wp theme list --status=active` for the new version, then load the changed pages.

### From the terminal over SSH

Same install, one line, no wp-admin clicks. The build still happens on GitHub (merge to `main` → `theme-latest` release); SSH only runs the install step.

One-time setup, in `~/.ssh/config` on your machine. Values come from hPanel → Websites → the site → Advanced → **SSH Access**; add your public key on that same page. Keep the real host, port, and username out of this repo — it is public.

```text
Host matthummel
  HostName <IP or host from hPanel>
  Port <port from hPanel>
  User <u… username from hPanel>
  IdentityFile ~/.ssh/id_ed25519
  IdentitiesOnly yes
  ServerAliveInterval 60
```

Deploy after the `Deploy Roots Production Ecosystem` run is green:

```bash
ssh matthummel 'set -- ~/websites/*/public_html; [ "$#" -eq 1 ] || { echo "expected one site root, found $#: $*" >&2; exit 1; }; cd "$1" && wp mh theme-update && { wp litespeed-purge all 2>/dev/null || wp cache flush; }'
```

Then clear Hostinger's own cache for the site (hPanel → **Clear cache**, or the Hostinger API `agency-hosting_cache_clear-website`). WP-CLI cannot reach that layer.

- WordPress on Hostinger shared hosting lives at `~/websites/<site-id>/public_html`; the glob resolves it so the id is not written down here. The `set --` / `$#` check refuses to run if the glob matches more than one directory (a second site on the same account), instead of handing `cd` an ambiguous list.
- `wp mh theme-update` is the theme's own command (`app/theme-updater.php`). It needs the GitHub token: `MH_GITHUB_TOKEN` in `wp-config.php`, or the token saved on the Update Theme screen. "No GitHub token is set" means neither is there.
- The purge step is tolerant on purpose: `wp litespeed-purge all` exists only where the LiteSpeed Cache plugin is active (on a site without the plugin it is "not a registered wp command"), so it falls back to `wp cache flush`. Either way the goal is the same: cached HTML must stop pointing at old Vite hashes.
- The login shell on Hostinger shared hosting is `ksh`, and WP-CLI is at `/usr/local/bin/wp`. Nothing to install.
- Test the key without a password prompt: `ssh -o BatchMode=yes matthummel 'echo ok'`.

The Hostinger VPS (`srv…hstgr.cloud`) is a separate, empty server; it does not host this site either.

## Must-use plugins (optional)

Companion MU plugins live in the repo under `mu-plugins/`. The theme zip includes them; `functions.php` loads the Rank Math REST meta file when it is **not** already installed at `wp-content/mu-plugins/`.

**Rank Math REST Meta** — exposes `rank_math_focus_keyword`, `rank_math_title`, and `rank_math_description` on posts in the REST API for users who can `edit_posts`.

Optional real must-use install (runs earlier than the theme; same file):

```bash
# Local Cloud
cp /workspace/mu-plugins/rank-math-rest-meta.php ~/wp-site/wp-content/mu-plugins/

# Live (Hostinger File Manager)
# Copy to: public_html/wp-content/mu-plugins/rank-math-rest-meta.php
```

## Local (Linux, SQLite)

```bash
ln -sfn /workspace ~/wp-site/wp-content/themes/matthummel
cp /workspace/mu-plugins/rank-math-rest-meta.php ~/wp-site/wp-content/mu-plugins/
cd ~/wp-site && wp theme activate matthummel
cd ~/wp-site && wp acorn view:clear
cd ~/wp-site && wp server --host=0.0.0.0 --port=8080
```

Admin: `admin` / `password`.

## Newsletter

The newsletter is Hostinger Reach, installed from hPanel as the Hostinger Reach plugin. Nothing in the theme stores addresses or sends letters. Put the Reach form block (choose **Use classic Reach Form** so the theme can style it) in Appearance → Widgets → **Footer: Get updates** and in the body of the Get updates page. Sending, confirmation, unsubscribe, and the audience all live in Reach.

Sites that ran the old self-hosted list (theme 3.6.20 to 3.7.14) still have the tables `wp_mh_newsletter`, `wp_mhn_subscribers`, `wp_mhn_events`, and `wp_mhn_archive`. Export those addresses into Reach before you deactivate and delete the old plugin; its uninstall drops its tables.
