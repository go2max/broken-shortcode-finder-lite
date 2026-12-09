# How It Works

## File map
```
broken-shortcode-finder.php         Main file: header, constants, loads classes, boots them
uninstall.php                       Clears scan-result transients on delete
includes/class-bsf-parser.php       BSF_Parser: pure text matching (no WordPress needed)
includes/class-broken-shortcode-finder.php  Broken_Shortcode_Finder: menu, scan, export, page
includes/class-bsf-settings.php     BSF_Settings: Settings & About page, Plugins-list link
assets/admin.css                    Styling for the Tools page
tests/                              Plain-PHP parser tests
```

## Data flow
1. Admin submits the scan form (`admin_post_bsf_scan`, nonce `bsf_scan`).
2. Handler checks `manage_options`, validates the post type against public types, fetches up to `bsf_scan_limit` posts.
3. For each post, `BSF_Parser::scan()` is given the content and the registered shortcode names.
4. Non-`registered` tokens become rows (post ID, title, status, name, class, context).
5. Up to 1000 rows go into transient `bsf_results_{user_id}` for one hour, then the user is redirected back with a count.
6. The page reads the transient and renders the table. Export (`admin_post_bsf_export`, nonce `bsf_export`) streams the same rows as CSV.

## Parser rules
- Strip `<pre>...</pre>` and `<code>...</code>`.
- Strip `[[...]]`.
- Regex: `[` + optional `/` + name starting with a letter (letters, digits, `_`, `-`) + optional attributes + optional `]`.
- No closing `]` = `malformed`; else name (lowercased) in the registered list = `registered`; otherwise `unregistered`.

## Options, storage
No options, tables or files. Only the transient above.

## Hooks
- Filter `bsf_scan_limit` (int, default 200): posts examined per scan.
- Action `bsf_admin_menu`: fires after the main Tools page is registered; used to add the Settings page.

## Security
Admin-only capability checks, nonces on both forms, output escaping, and no execution of content.
