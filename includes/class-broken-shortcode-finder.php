<?php
/**
 * Scan engine, CSV export and the main admin screen.
 *
 * @package BrokenShortcodeFinder
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * Core of the plugin: registers the Tools page, runs a read-only scan when an
 * administrator submits the form, stores the findings briefly, and can export
 * them as CSV. It never runs shortcodes and never saves changes to any post.
 */
final class Broken_Shortcode_Finder {
	/** Slug of the Tools > Broken Shortcodes page. */
	const PAGE = 'broken-shortcode-finder';
	/** Safety cap: max posts examined per scan (keeps memory/time bounded). Filterable via 'bsf_scan_limit'. */
	const LIMIT = 200;

	/** Hook the admin page, stylesheet, and the two form handlers into WordPress. */
	public static function boot() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );
		add_action( 'admin_post_bsf_scan', array( __CLASS__, 'scan' ) );
		add_action( 'admin_post_bsf_export', array( __CLASS__, 'export' ) );
	}

	public static function menu() {
		add_management_page( __( 'Broken Shortcode Finder', 'broken-shortcode-finder' ), __( 'Broken Shortcodes', 'broken-shortcode-finder' ), 'manage_options', self::PAGE, array( __CLASS__, 'render' ) );
		/**
		 * Fires after the main Tools page is registered so the Settings & About
		 * page can be added as a sibling submenu item.
		 */
		do_action( 'bsf_admin_menu' );
	}

	/** Load our small stylesheet, but only on our own page. */
	public static function assets( $hook ) { if ( 'tools_page_' . self::PAGE === $hook ) { wp_enqueue_style( 'bsf-admin', BSF_URL . 'assets/admin.css', array(), BSF_VERSION ); } }
	/** Per-user transient name where the latest scan results are kept (so users don't see each other's). */
	private static function key() { return 'bsf_results_' . get_current_user_id(); }
	/** Gatekeeper for both form handlers: admins only, plus a valid nonce (blocks forged requests). */
	private static function authorize( $action ) { if ( ! current_user_can( 'manage_options' ) ) { wp_die( esc_html__( 'You are not allowed to run this audit.', 'broken-shortcode-finder' ), '', array( 'response' => 403 ) ); } check_admin_referer( $action ); }

	/**
	 * Handle the scan form: read up to LIMIT posts of the chosen type, pattern-match
	 * their text, keep non-registered tokens (max 1000 rows) for an hour, then redirect back.
	 */
	public static function scan() {
		self::authorize( 'bsf_scan' );
		$type = isset( $_POST['post_type'] ) && is_string( $_POST['post_type'] ) ? sanitize_key( wp_unslash( $_POST['post_type'] ) ) : 'post';
		$types = get_post_types( array( 'public' => true ), 'names' );
		if ( ! in_array( $type, $types, true ) ) { $type = 'post'; }
		/** Developers can adjust the per-scan post cap with the 'bsf_scan_limit' filter. */
		$limit = (int) apply_filters( 'bsf_scan_limit', self::LIMIT );
		$posts = get_posts( array( 'post_type' => $type, 'post_status' => array( 'publish', 'draft', 'pending', 'private' ), 'numberposts' => $limit, 'orderby' => 'ID', 'order' => 'ASC' ) );
		global $shortcode_tags;
		$registered = is_array( $shortcode_tags ) ? array_keys( $shortcode_tags ) : array();
		$rows = array();
		foreach ( $posts as $post ) {
			foreach ( BSF_Parser::findings( $post->post_content, $registered ) as $token ) {
				$rows[] = array( 'post_id' => (int) $post->ID, 'title' => $post->post_title, 'status' => $post->post_status, 'name' => $token['name'], 'classification' => $token['classification'], 'context' => BSF_Parser::context( $post->post_content, $token['offset'] ) );
			}
		}
		set_transient( self::key(), array( 'created' => time(), 'type' => $type, 'rows' => array_slice( $rows, 0, 1000 ) ), HOUR_IN_SECONDS );
		wp_safe_redirect( add_query_arg( array( 'page' => self::PAGE, 'bsf_notice' => 'scanned', 'bsf_count' => count( $rows ) ), admin_url( 'tools.php' ) ) ); exit;
	}

	/** Stream the most recent findings as a CSV download (or redirect if they expired). */
	public static function export() {
		self::authorize( 'bsf_export' ); $data = get_transient( self::key() );
		if ( ! is_array( $data ) || empty( $data['rows'] ) ) { wp_safe_redirect( add_query_arg( array( 'page' => self::PAGE, 'bsf_notice' => 'expired' ), admin_url( 'tools.php' ) ) ); exit; }
		nocache_headers(); header( 'Content-Type: text/csv; charset=utf-8' ); header( 'Content-Disposition: attachment; filename=broken-shortcodes-' . gmdate( 'Y-m-d-His' ) . '.csv' );
		$out = fopen( 'php://output', 'w' ); BSF_Csv::put( $out, BSF_Csv::HEADERS );
		foreach ( $data['rows'] as $row ) { BSF_Csv::put( $out, BSF_Csv::row( $row ) ); } fclose( $out ); exit;
	}

	/** Draw the Tools > Broken Shortcodes page: scan form, notice, and findings table. */
	public static function render() {
		if ( ! current_user_can( 'manage_options' ) ) { return; } $data = get_transient( self::key() ); $rows = is_array( $data ) ? $data['rows'] : array();
		echo '<div class="wrap mts-audit"><h1>' . esc_html__( 'Broken Shortcode Finder', 'broken-shortcode-finder' ) . '</h1><p>' . esc_html__( 'Read-only detection for unregistered and malformed shortcode-like tokens. Content is never executed or changed.', 'broken-shortcode-finder' ) . '</p>';
		if ( 'scanned' === sanitize_key( wp_unslash( $_GET['bsf_notice'] ?? '' ) ) ) { echo '<div class="notice notice-success"><p>' . esc_html( sprintf( __( 'Scan completed with %d findings.', 'broken-shortcode-finder' ), absint( $_GET['bsf_count'] ?? 0 ) ) ) . '</p></div>'; }
		echo '<form class="mts-panel" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="bsf_scan">'; wp_nonce_field( 'bsf_scan' ); echo '<label>' . esc_html__( 'Post type', 'broken-shortcode-finder' ) . '<select name="post_type">';
		foreach ( get_post_types( array( 'public' => true ), 'objects' ) as $type ) { echo '<option value="' . esc_attr( $type->name ) . '"' . selected( $data['type'] ?? 'post', $type->name, false ) . '>' . esc_html( $type->labels->singular_name ) . '</option>'; } echo '</select></label>'; submit_button( __( 'Run read-only scan', 'broken-shortcode-finder' ), 'primary', 'submit', false ); echo '</form>';
		if ( $rows ) { echo '<section class="mts-panel"><div class="mts-heading"><h2>' . esc_html__( 'Findings', 'broken-shortcode-finder' ) . '</h2><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="bsf_export">'; wp_nonce_field( 'bsf_export' ); submit_button( __( 'Export CSV', 'broken-shortcode-finder' ), 'secondary', 'submit', false ); echo '</form></div><div class="mts-table"><table class="widefat striped"><thead><tr><th>Post</th><th>Token</th><th>Class</th><th>Context</th></tr></thead><tbody>';
			foreach ( $rows as $row ) { echo '<tr><td><a href="' . esc_url( get_edit_post_link( $row['post_id'] ) ) . '">' . esc_html( $row['title'] ?: '(no title)' ) . '</a></td><td>[' . esc_html( $row['name'] ) . ']</td><td>' . esc_html( $row['classification'] ) . '</td><td><code>' . esc_html( $row['context'] ) . '</code></td></tr>'; } echo '</tbody></table></div></section>'; }
		echo '<p class="description">' . esc_html__( 'Code samples and shortcodes registered only under different runtime conditions may require manual review.', 'broken-shortcode-finder' ) . '</p></div>';
	}
}
