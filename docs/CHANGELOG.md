# Changelog

## Unreleased
* Fix: the Context snippet was cut from tag-stripped text using an offset from the raw content, so on HTML posts it was often empty or showed the wrong text. It now always contains the token.
* Fix: the Context snippet could split a multibyte character, producing invalid UTF-8 that WordPress escaped to an empty cell.
* Fix: enclosing shortcodes were reported twice (`[name]` and `[/name]`). Paired closing tags are now folded into the opening tag; orphan closing tags are reported as `/name`.
* Fix: CSV export now guards against spreadsheet formula injection and writes RFC 4180 CSV (no backslash escaping; no PHP 8.4 deprecation notice).
* Content inside `<script>` and `<style>` is ignored, like `<pre>` and `<code>`.
* The post-type selector remembers the last scanned type.
* Tests moved to PHPUnit; GitHub Actions CI runs lint and tests on PHP 7.4, 8.1, 8.3 and 8.4.

## 1.1.0
* Added a Settings & About screen (Tools > Shortcode Finder Settings).
* Added guarded, non-destructive `uninstall.php`.
* Added a minimal test suite for the token parser.
* Repackaged as a single standalone plugin with plain-English code comments and documentation.

## 1.0.0
* Initial release with bounded scanning, classifications, editor links, and CSV export.
