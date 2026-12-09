<?php
/**
 * The shortcode-token parser.
 *
 * @package BrokenShortcodeFinder
 */

if ( ! defined( 'ABSPATH' ) && ! defined( 'BSF_TESTING' ) ) { exit; }

/**
 * Pure text-matching helper with no WordPress dependency (apart from
 * wp_strip_all_tags in context()), so it is easy to unit test.
 */
final class BSF_Parser {
	/**
	 * Find shortcode-like tokens in some text and label each one.
	 *
	 * Steps: (1) drop <pre>/<code> blocks, since code samples are not real
	 * shortcodes; (2) drop [[escaped]] examples, which WordPress prints
	 * literally; (3) find every "[name ...]" or "[/name]" token.
	 * A token with no closing bracket is "malformed"; otherwise it is
	 * "registered" or "unregistered" depending on the supplied name list
	 * (compared case-insensitively). Nothing is ever executed.
	 *
	 * @param string   $content    Raw post content.
	 * @param string[] $registered Names of currently registered shortcodes.
	 * @return array[] Each item: name, raw, offset, classification.
	 */
	public static function scan( $content, array $registered ) {
		$content = preg_replace( '#<(pre|code)\b[^>]*>.*?</\1>#is', '', (string) $content );
		$content = preg_replace( '/\[\[[\s\S]*?\]\]/', '', $content );
		$registered = array_fill_keys( array_map( 'strtolower', $registered ), true );
		$results = array();
		if ( preg_match_all( '/\[(\/)?([A-Za-z][A-Za-z0-9_-]*)(?:\s[^\[\]]*)?\]?/', $content, $matches, PREG_OFFSET_CAPTURE ) ) {
			foreach ( $matches[0] as $index => $match ) {
				$raw = $match[0]; $name = strtolower( $matches[2][ $index ][0] );
				$closed = ']' === substr( $raw, -1 );
				$results[] = array(
					'name' => $name,
					'raw' => $raw,
					'offset' => $match[1],
					'classification' => $closed ? ( isset( $registered[ $name ] ) ? 'registered' : 'unregistered' ) : 'malformed',
				);
			}
		}
		return $results;
	}

	/**
	 * Build a short plain-text snippet around a match so a human can see
	 * where it lives. Tags are stripped and whitespace squashed first.
	 *
	 * @param string $content Raw post content.
	 * @param int    $offset  Byte offset of the match.
	 * @param int    $length  Snippet length.
	 * @return string
	 */
	public static function context( $content, $offset, $length = 80 ) {
		$text = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( (string) $content ) ) );
		$start = max( 0, (int) $offset - (int) floor( $length / 2 ) );
		return substr( $text, $start, $length );
	}
}

