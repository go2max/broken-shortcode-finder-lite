# Installation

**Requirements:** WordPress 6.2+, PHP 7.4+, an administrator account.

## Option 1: Upload a ZIP
1. On GitHub click **Code > Download ZIP** (tests and other development files are excluded via `.gitattributes`), or zip the folder that contains `broken-shortcode-finder.php` yourself.
2. In WordPress go to **Plugins > Add New > Upload Plugin**, choose the ZIP, install, then **Activate**.

## Option 2: Copy the folder
1. Copy the folder to `wp-content/plugins/broken-shortcode-finder/`.
2. Activate it from **Plugins**.

## Check it worked
You should see **Tools > Broken Shortcodes** and **Tools > Shortcode Finder Settings**.

## Uninstall
Deactivate, then click **Delete**. This removes only the temporary scan-result transients. Your posts are untouched.
