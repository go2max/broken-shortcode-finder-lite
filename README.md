# Broken Shortcode Finder

A small, safe WordPress plugin that finds **broken shortcodes** in your posts, such as `[old_slider id="3"]` left behind after you removed the plugin that provided it, or `[gallery` with a missing closing bracket.

It only **reads** your content. It never runs shortcodes, never edits posts, and never talks to the internet.

## Why

When a plugin or theme is removed, its shortcodes stay in your content and appear to visitors as raw bracketed text. On a site with hundreds of posts these are very hard to spot by eye. This plugin gives you a tidy list with a link to each post so you can fix them.

## Features

- Read-only scan of any public post type (posts, pages, custom types).
- Classifies each token as `unregistered` (no active plugin provides it) or `malformed` (no closing bracket).
- Skips `[[escaped]]` examples and anything inside `<pre>` / `<code>`.
- Links each finding to its edit screen, with a short text snippet for context.
- Export findings to CSV.
- Settings & About page (version and scan limit).
- Safety limits: 200 posts per scan, 1000 findings kept.

## Quick start

1. Copy this folder into `wp-content/plugins/` and activate **Broken Shortcode Finder**.
2. Go to **Tools > Broken Shortcodes**.
3. Pick a post type and click **Run read-only scan**.
4. Review the table, click a title to open the post, fix or remove the token.
5. Optionally click **Export CSV**.

## Install

Download or clone this repo, then either upload the zipped folder via **Plugins > Add New > Upload Plugin**, or place the folder in `wp-content/plugins/`. See [docs/INSTALLATION.md](docs/INSTALLATION.md).

## Usage walkthrough

1. Log in as an administrator (the `manage_options` capability is required).
2. Open **Tools > Broken Shortcodes** and choose a post type.
3. After the scan you will see "Scan completed with N findings." and a table with Post, Token, Class and Context.
4. `unregistered` usually means a plugin was removed or deactivated; `malformed` usually means a typo.
5. Findings last for one hour (so the CSV export works) and are then discarded.

More detail in [docs/USER_GUIDE.md](docs/USER_GUIDE.md).

## How it works under the hood

1. The scan form posts to `admin-post.php` with a nonce; the handler checks capability and nonce.
2. Up to 200 posts (publish, draft, pending, private) of the chosen type are fetched by ascending ID.
3. WordPress's list of registered shortcodes (`$shortcode_tags`) is read.
4. `BSF_Parser::scan()` removes `<pre>`/`<code>` blocks and `[[escaped]]` text, then uses a regular expression to find `[name ...]` tokens and labels each one.
5. Non-registered tokens are saved (max 1000) in a per-user transient for one hour and shown in a table.

See [docs/HOW_IT_WORKS.md](docs/HOW_IT_WORKS.md) for the file map and hooks.

## Privacy and safety

- **Reads:** post titles, statuses, content, and the list of registered shortcodes.
- **Writes:** one short-lived per-user transient (`bsf_results_{user_id}`), removed on uninstall.
- **Never:** executes shortcodes, modifies posts, creates tables/options/files, makes network requests, or sends data anywhere.

## Limitations

- Pattern matching, not a full WordPress parse: a shortcode registered only under certain conditions (e.g. on the front end only) may be flagged as unregistered.
- Block-editor comment attributes and unusual nesting may produce false positives or misses.
- Only the first 200 posts (by ID) are scanned per run, and at most 1000 findings are kept.
- The context snippet is a rough guide, taken from tag-stripped text.

## FAQ

**Will it fix things for me?** No, it only reports.
**Is it safe on a live site?** It is read-only, but see the note on AI below and try staging first.
**Can I scan more than 200 posts?** Use the `bsf_scan_limit` filter, mindful of memory and time. More in [docs/FAQ.md](docs/FAQ.md).

## Running tests

No WordPress or PHPUnit needed, only the PHP CLI:

```
php tests/ParserTest.php
```

## Contributing

Issues and pull requests are welcome. See [docs/CONTRIBUTING.md](docs/CONTRIBUTING.md).

Want to try it on a real site first? Follow the hands-on checklist in [docs/TESTING.md](docs/TESTING.md).

## About / Built with AI

This plugin was designed and written by **Maxxed AI**. The code is AI-generated and human-reviewed and directed. Please be honest with yourself about what that means: review the code before using it in production, test on a staging copy first, and keep backups. It is read-only by design, but no software is guaranteed bug-free.

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).
