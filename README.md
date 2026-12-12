# Broken Shortcode Finder

[![CI](https://github.com/go2max/broken-shortcode-finder-lite/actions/workflows/ci.yml/badge.svg)](https://github.com/go2max/broken-shortcode-finder-lite/actions/workflows/ci.yml)
![PHP 7.4+](https://img.shields.io/badge/PHP-7.4%2B-777bb4)
![WordPress 6.2+](https://img.shields.io/badge/WordPress-6.2%2B-21759b)
[![License: GPL v2+](https://img.shields.io/badge/license-GPL--2.0--or--later-blue)](LICENSE)

A read-only WordPress plugin that lists the shortcodes left behind in your posts, such as `[old_slider id="3"]` from a plugin you removed or a `[caption` with no closing bracket, so you can fix them before visitors see raw brackets.

![Findings table after scanning posts: unregistered and malformed shortcodes with links and context](assets/screenshots/findings-posts.png)

<sub>Real screenshot: WordPress 7.2 on PHP 8.3 (WordPress Playground) with demo posts.</sub>

## Features

- **Read-only.** Never runs shortcodes, never edits posts, never makes network requests.
- **Two kinds of problems.** `unregistered` (no active plugin provides it) and `malformed` (missing `]`).
- **Fewer false alarms.** Skips `[[escaped]]` examples and anything inside `<pre>`, `<code>`, `<script>` or `<style>`. Registered shortcodes are not listed, and `[x]...[/x]` is reported once.
- **Every finding is actionable.** Post title links to the editor, with a plain-text snippet around the token.
- **Any public post type.** Posts, pages, products, custom types. Drafts, pending and private posts are included.
- **CSV export.** Spreadsheet-safe (formula-like cells are neutralised).
- **Bounded.** 200 posts per scan (filterable) and 1000 findings kept.

## Install

**As a zip:** on GitHub click **Code > Download ZIP** (development files are excluded from the archive), then in WordPress go to **Plugins > Add New > Upload Plugin**, upload the zip and activate **Broken Shortcode Finder**.

**From source:**

```bash
cd wp-content/plugins
git clone https://github.com/go2max/broken-shortcode-finder-lite.git broken-shortcode-finder
wp plugin activate broken-shortcode-finder   # or activate it on the Plugins screen
```

No build step and no runtime dependencies. More in [docs/INSTALLATION.md](docs/INSTALLATION.md).

## Usage

1. As an administrator, open **Tools > Broken Shortcodes**.
2. Pick a post type and click **Run read-only scan**.
3. Click a post title to open it, then remove or fix the token (or reinstall the plugin that provided it).
4. Optionally click **Export CSV** to share the list. Results are kept for one hour.

![Scanning pages: Divi and accordion leftovers](assets/screenshots/findings-pages.png)

Step-by-step guide: [docs/USER_GUIDE.md](docs/USER_GUIDE.md). Manual test checklist: [docs/TESTING.md](docs/TESTING.md).

## FAQ

**Will it fix things for me?** No. It only reports, so nothing can break.

**A shortcode that works on my site is listed as `unregistered`. Why?** Some plugins register shortcodes only on the front end or under certain conditions, so they aren't registered during an admin scan. Check those by hand.

**Can I scan more than 200 posts?** Yes: `add_filter( 'bsf_scan_limit', fn() => 500 );`. Larger values use more memory and time.

**What does it store?** One per-user transient (`bsf_results_{user_id}`) for an hour, deleted on uninstall. No options, tables or files, and nothing leaves your site.

**Does it work on multisite?** It runs per site but hasn't been specifically tested on multisite.

More in [docs/FAQ.md](docs/FAQ.md). How the scan works: [docs/HOW_IT_WORKS.md](docs/HOW_IT_WORKS.md).

## Requirements

- WordPress 6.2 or later
- PHP 7.4 or later
- An account with the `manage_options` capability (administrators)

## Development

```bash
composer install
vendor/bin/phpunit   # unit tests for the parser and CSV helpers
composer lint        # php -l on every PHP file
```

CI runs lint and PHPUnit on PHP 7.4, 8.1, 8.3 and 8.4.

## Contributing

Issues and pull requests are welcome. Please keep the plugin read-only and add tests for parser changes. See [docs/CONTRIBUTING.md](docs/CONTRIBUTING.md).

AI-generated code, human-reviewed and directed by Maxxed AI. Try it on a staging site first.

## License

[GPL-2.0-or-later](LICENSE).
