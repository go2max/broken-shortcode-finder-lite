<?php
/**
 * CSV helpers for the findings export.
 *
 * @package BrokenShortcodeFinder
 */

if ( ! defined( 'ABSPATH' ) && ! defined( 'BSF_TESTING' ) ) { exit; }

/**
 * Pure helpers (no WordPress dependency) that turn finding rows into safe CSV.
 */
final class BSF_Csv {
	/** Column headers, in the same order as the values returned by row(). */
	const HEADERS = array( 'Post ID', 'Title', 'Status', 'Shortcode', 'Classification', 'Context' );

	/**
	 * Neutralise spreadsheet formula injection. Post titles and content are
	 * written by authors/editors, but the CSV is opened by an administrator;
	 * a cell starting with =, +, -, @, tab or CR would be run as a formula by
	 * Excel/LibreOffice/Sheets. Prefixing a single quote keeps it as text.
	 *
	 * @param mixed $value Cell value.
	 * @return string|int
	 */
	public static function cell( $value ) {
		if ( is_int( $value ) ) { return $value; }
		$value = (string) $value;
		if ( '' !== $value && false !== strpos( "=+-@\t\r", $value[0] ) ) {
			return "'" . $value;
		}
		return $value;
	}

	/**
	 * Map a stored finding row to an ordered, sanitised list of CSV cells.
	 *
	 * @param array $row Finding row as stored by the scan.
	 * @return array
	 */
	public static function row( array $row ) {
		$keys = array( 'post_id', 'title', 'status', 'name', 'classification', 'context' );
		$out  = array();
		foreach ( $keys as $key ) {
			$out[] = self::cell( $row[ $key ] ?? '' );
		}
		return $out;
	}

	/**
	 * Write one line of CSV (RFC 4180 quoting, no backslash escaping).
	 *
	 * @param resource $handle Open stream.
	 * @param array    $fields Cells.
	 * @return void
	 */
	public static function put( $handle, array $fields ) {
		fputcsv( $handle, $fields, ',', '"', '' );
	}
}
