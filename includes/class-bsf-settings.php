<?php
/**
 * Settings & About screen and plugin-list shortcut link.
 *
 * @package BrokenShortcodeFinder
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * A tiny read-only "Settings & About" page (Tools > Shortcode Finder Settings)
 * plus a "Settings" link on the Plugins screen. There are no editable
 * settings today; the page simply shows the version and the scan limit.
 */
final class BSF_Settings {
	const SETTINGS_PAGE = 'broken-shortcode-finder-settings';

	/** Register our hooks. */
	public static function boot() {
		add_action( 'bsf_admin_menu', array( __CLASS__, 'settings_menu' ) );
		add_filter( 'plugin_action_links_' . BSF_BASENAME, array( __CLASS__, 'action_links' ) );
	}

	/** Add the Settings & About page under the Tools menu. */
	public static function settings_menu() {
		add_submenu_page(
			'tools.php',
			__( 'Broken Shortcode Finder - Settings', 'broken-shortcode-finder' ),
			__( 'Shortcode Finder Settings', 'broken-shortcode-finder' ),
			'manage_options',
			self::SETTINGS_PAGE,
			array( __CLASS__, 'render_settings' )
		);
	}

	/** Draw the page. Administrators only. */
	public static function render_settings() {
		if ( ! current_user_can( 'manage_options' ) ) { return; }
		echo '<div class="wrap"><h1>' . esc_html__( 'Broken Shortcode Finder - Settings & About', 'broken-shortcode-finder' ) . '</h1>';
		echo '<table class="widefat" style="max-width:640px"><tbody>';
		echo '<tr><th scope="row">' . esc_html__( 'Version', 'broken-shortcode-finder' ) . '</th><td>' . esc_html( BSF_VERSION ) . '</td></tr>';
		// The scan limit is a safety cap so one scan can't exhaust memory or time on huge sites.
		echo '<tr><th scope="row">' . esc_html__( 'Scan limit', 'broken-shortcode-finder' ) . '</th><td>' . esc_html( sprintf( /* translators: %d: number of posts */ __( '%d posts per scan', 'broken-shortcode-finder' ), (int) apply_filters( 'bsf_scan_limit', Broken_Shortcode_Finder::LIMIT ) ) ) . '</td></tr>';
		echo '</tbody></table>';
		echo '<h2>' . esc_html__( 'About', 'broken-shortcode-finder' ) . '</h2><p>' . esc_html__( 'Broken Shortcode Finder scans posts for unregistered or malformed shortcode-like tokens without ever executing content.', 'broken-shortcode-finder' ) . '</p>';
		echo '</div>';
	}

	/**
	 * Add a "Settings" link next to Activate/Deactivate on the Plugins screen.
	 *
	 * @param array $links Existing action links.
	 * @return array
	 */
	public static function action_links( $links ) {
		$links[] = '<a href="' . esc_url( admin_url( 'tools.php?page=' . self::SETTINGS_PAGE ) ) . '">' . esc_html__( 'Settings', 'broken-shortcode-finder' ) . '</a>';
		return $links;
	}
}
