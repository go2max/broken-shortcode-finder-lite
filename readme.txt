=== Broken Shortcode Finder ===
Tags: shortcode, audit, maintenance, content
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Find unregistered and malformed shortcode-like tokens without executing or changing your content.

== Description ==

Old plugins leave shortcodes behind. When a plugin is removed, text like `[old_slider id="3"]` stays in your posts and shows up as raw text for visitors. Broken Shortcode Finder helps you find them.

It scans a bounded set of posts, identifies unregistered or malformed shortcode-like tokens, links each finding to the editor, and exports the review list to CSV. It ignores escaped examples (`[[like_this]]`) and code blocks. It never executes or edits post content.

= Features =

* Read-only scan of any public post type.
* Labels each token as "unregistered" (no plugin provides it) or "malformed" (missing closing bracket).
* Direct links from each finding to the post editor.
* CSV export of the current findings.
* Settings & About screen under Tools.
* Safety cap of 200 posts per scan (adjustable by developers with the `bsf_scan_limit` filter).

AI-generated code, human-reviewed and directed by Maxxed AI. Try it on a staging site first.

== Installation ==

1. Upload the plugin ZIP (Plugins > Add New > Upload Plugin) and activate it.
2. Open Tools > Broken Shortcodes.
3. Choose a post type and run the read-only scan.

== Frequently Asked Questions ==

= Does this plugin change or execute my content? =

No. Scanning is read-only; content is only pattern-matched, never executed, saved, or altered.

= Where are scan results stored? =

In a short-lived per-user WordPress transient (up to one hour) so they can be exported to CSV. They then expire automatically.

= Is there a limit on how many posts are scanned? =

Yes, 200 posts per run, ordered by post ID, to keep scans fast and safe. Developers can change it with the `bsf_scan_limit` filter.

== Privacy ==

This plugin does not transmit any data off your site. It reads post content already stored in your database to produce an on-screen report and an optional CSV you download yourself.

== Uninstall ==

Uninstalling removes the short-lived per-user scan-result transients. No options, tables or files are written, so nothing else needs cleanup.

== Screenshots ==

1. Findings after scanning posts: unregistered and malformed shortcodes, each linked to its editor with a context snippet.
2. Scanning pages finds page-builder leftovers such as Divi `[et_pb_*]` and accordion shortcodes.

== Changelog ==

= Unreleased =
* Fix: context snippets were often empty or wrong on HTML content, and could contain broken UTF-8.
* Fix: enclosing shortcodes are no longer reported twice (opening and closing tag).
* Fix: CSV export guards against spreadsheet formula injection.
* Ignore shortcode-like text inside script and style blocks.

= 1.1.0 =
* Added a Settings & About screen.
* Added a guarded, non-destructive uninstall routine.
* Added a minimal parser test suite.

= 1.0.0 =
* Initial release with bounded scanning, classifications, editor links, and CSV export.
