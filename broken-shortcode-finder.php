<?php
/**
 * Plugin Name:       Broken Shortcode Finder
 * Plugin URI:        https://github.com/go2max/broken-shortcode-finder-lite
 * Description:       Find unregistered and malformed shortcode-like tokens without executing post content.
 * Version:           1.1.0
 * Author:            Maxxed AI
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       broken-shortcode-finder
 * Requires at least: 6.2
 * Requires PHP:      7.4
 *
 * @package BrokenShortcodeFinder
 */

// Stop anyone from running this file directly (outside WordPress).
if ( ! defined( 'ABSPATH' ) ) { exit; }

// Handy constants used across the plugin.
define( 'BSF_VERSION', '1.1.0' );
define( 'BSF_DIR', plugin_dir_path( __FILE__ ) );          // Filesystem path, trailing slash.
define( 'BSF_URL', plugin_dir_url( __FILE__ ) );           // Public URL, trailing slash (used for CSS).
define( 'BSF_BASENAME', plugin_basename( __FILE__ ) );     // e.g. "broken-shortcode-finder/broken-shortcode-finder.php".

// Load the classes: the pure parser and CSV helpers, the admin screen/scan
// engine, and the small Settings & About page.
require_once BSF_DIR . 'includes/class-bsf-parser.php';
require_once BSF_DIR . 'includes/class-bsf-csv.php';
require_once BSF_DIR . 'includes/class-broken-shortcode-finder.php';
require_once BSF_DIR . 'includes/class-bsf-settings.php';

// Hook everything into WordPress.
Broken_Shortcode_Finder::boot();
BSF_Settings::boot();
