# Manual test checklist

A hands-on checklist for trying **Broken Shortcode Finder** on a real WordPress site before you rely on it. The automated tests cover the plugin's logic; this list covers what they can't: activation, the admin screens, saving, exporting and uninstalling.

> Use a throwaway site (LocalWP, Docker, or a staging copy), never a live one. Tick each box as you go and note anything odd.

**Environment:** WordPress ______  PHP ______  Theme ______  Date ______

## 1. Install and activate
- [ ] Copy the plugin folder into `wp-content/plugins/` (or upload the ZIP) and activate it.
- [ ] Activation shows no PHP warnings or notices (turn on `WP_DEBUG` and check `wp-content/debug.log`).
- [ ] The plugin appears in the Plugins list with the right name, version and author.
- [ ] Activating a second time, or alongside other plugins, causes no errors.

## 2. Menu and permissions
- [ ] **Tools → Broken Shortcode Finder** and **Shortcode Finder Settings** both appear for administrators.
- [ ] Log in as a user *without* the required capability: the screen is hidden and a direct link is refused.

## 3. Main workflow
- [ ] Create a post containing `[this_does_not_exist]` and a post with a real shortcode such as `[gallery]`. Run a scan.
- [ ] The unregistered shortcode is reported; the working one is not.
- [ ] Add a malformed one (for example `[gallery` with no closing bracket) and confirm it is flagged.
- [ ] Deactivate a plugin that provides a shortcode, re-scan, and confirm its shortcode now shows as broken.
- [ ] The scan reads content only and **never runs** shortcodes (no output, emails or side effects).

## 4. Export
- [ ] Export the findings as CSV. Columns: post ID, title and shortcode are all present.
- [ ] Exporting before any scan redirects back politely instead of erroring.

## 5. Edge cases
- [ ] With more than 200 posts, the scan stops at its cap and says so.
- [ ] Shortcodes inside code blocks or escaped as `[[example]]` are handled as the docs describe.
- [ ] Posts with no shortcodes, and empty posts, produce no errors.

## 6. Uninstall
- [ ] Deactivate, then delete the plugin from the Plugins screen.
- [ ] No errors appear. Plugin options, if any, are removed:
  - [ ] Look for leftover `bsf_` entries in `wp_options` and transients.
- [ ] Your own content (posts, pages, media, users) is untouched.

## 7. Accessibility and security quick pass
- [ ] You can reach every control with the keyboard alone, and the focus outline is visible.
- [ ] Every form field has a label, and messages are readable without relying on colour.
- [ ] Forms use nonces: submitting a saved form after logging out is rejected.
- [ ] Odd input (`<script>alert(1)</script>`, very long text, emoji) is shown as plain text, never run.

## Results
| Section | Pass / Fail | Notes |
|---|---|---|
| Install | | |
| Permissions | | |
| Workflow | | |
| Export | | |
| Edge cases | | |
| Uninstall | | |
| Accessibility / security | | |

Found a bug? Open an issue and include your WordPress and PHP versions, the steps, and what you expected.

---
*Written by Maxxed AI. The plugin and these docs are AI-generated, so please check results yourself.*
