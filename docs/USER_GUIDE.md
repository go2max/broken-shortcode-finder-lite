# User Guide

## Running a scan
Open **Tools > Broken Shortcodes**, choose a post type, and press **Run read-only scan**. Posts in publish, draft, pending and private status are included.

## Reading the results
| Column | Meaning |
|---|---|
| Post | Title, linked to the edit screen |
| Token | The shortcode name found, shown as `[name]` |
| Class | `unregistered` or `malformed` |
| Context | A short text snippet near the token |

- **unregistered**: well-formed, but no active plugin/theme provides it. Often left behind by a removed plugin. If the plugin is only deactivated, reactivate it and rescan.
- **malformed**: opened with `[` but never closed with `]`. Usually a typo.

Fully registered shortcodes are not listed.

## What is skipped
Anything inside `<pre>` or `<code>`, and escaped examples like `[[gallery]]`.

## Exporting
Click **Export CSV** (columns: Post ID, Title, Status, Shortcode, Classification, Context). Results are kept for one hour; after that, scan again.

## Limits
200 posts per scan (ordered by ID, oldest first) and 1000 findings kept. These keep scans quick and safe.

## Settings & About
**Tools > Shortcode Finder Settings** shows the version and the scan limit. There are no editable settings.

## Fixing findings
The plugin never edits content. Open each post and remove the token or reinstall the plugin that provides it.
