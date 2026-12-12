# FAQ

**Does it change my posts?** No. It only reads.

**Does it run the shortcodes?** No. It matches text patterns only, so nothing can have side effects.

**Why is a working shortcode listed as unregistered?** It may be registered only on the front end, or only when some condition is met, so it was not registered during an admin scan. Review manually.

**Why was something in a code block not listed?** `<pre>`, `<code>`, `<script>` and `<style>` contents and `[[escaped]]` examples are deliberately ignored.

**Can I scan more than 200 posts?** Add a filter, for example `add_filter( 'bsf_scan_limit', fn() => 500 );`. Larger values use more memory and time.

**Where is data stored?** In a per-user transient for up to one hour. Nothing leaves your site.

**Does it work on multisite?** It has not been specifically tested on multisite.

**Who wrote it?** Maxxed AI. See the README's About section.
