<?php
/**
 * The shortcode-token parser.
 *
 * @package BrokenShortcodeFinder
 */

if ( ! defined( 'ABSPATH' ) && ! defined( 'BSF_TESTING' ) ) { exit; }

/**
 * Pure text-matching helper with no WordPress dependency, so it is easy to
 * unit test.
 */
final class BSF_Parser {
	/**
	 * Find shortcode-like tokens in some text and label each one.
	 *
	 * Steps: (1) blank out <pre>/<code>/<script>/<style> blocks, since code
	 * samples are not real shortcodes; (2) blank out [[escaped]] examples,
	 * which WordPress prints literally; (3) find every "[name ...]" or
	 * "[/name]" token. Blanking (rather than deleting) keeps every byte
	 * offset pointing at the same place in the original content.
	 * A token with no closing bracket is "malformed"; otherwise it is
	 * "registered" or "unregistered" depending on the supplied name list
	 * (compared case-insensitively). Nothing is ever executed.
	 *
	 * @param string   $content    Raw post content.
	 * @param string[] $registered Names of currently registered shortcodes.
	 * @return array[] Each item: name, raw, offset (byte offset in $content), closing, classification.
	 */
	public static function scan( $content, array $registered ) {
		$content = self::mask( '#<(pre|code|script|style)\b[^>]*>.*?</\1>#is', (string) $content );
		$content = self::mask( '/\[\[[\s\S]*?\]\]/', $content );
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
					'closing' => '/' === $matches[1][ $index ][0],
					'classification' => $closed ? ( isset( $registered[ $name ] ) ? 'registered' : 'unregistered' ) : 'malformed',
				);
			}
		}
		return $results;
	}

	/**
	 * The tokens worth reporting: everything except registered shortcodes,
	 * and except closing tags such as [/old_slider] whose opening tag is
	 * already reported for the same content (one finding per shortcode, not
	 * two). A closing tag with no opening tag is still reported, as "/name".
	 *
	 * @param string   $content    Raw post content.
	 * @param string[] $registered Names of currently registered shortcodes.
	 * @return array[] Same shape as scan().
	 */
	public static function findings( $content, array $registered ) {
		$tokens  = self::scan( $content, $registered );
		$opened  = array();
		foreach ( $tokens as $token ) {
			if ( ! $token['closing'] ) { $opened[ $token['name'] ] = true; }
		}
		$out = array();
		foreach ( $tokens as $token ) {
			if ( 'registered' === $token['classification'] ) { continue; }
			if ( $token['closing'] ) {
				if ( isset( $opened[ $token['name'] ] ) ) { continue; }
				$token['name'] = '/' . $token['name'];
			}
			$out[] = $token;
		}
		return $out;
	}

	/**
	 * Build a short plain-text snippet around a match so a human can see
	 * where it lives. HTML tags are blanked (offsets stay valid), whitespace
	 * is squashed, and the result is cut on character boundaries so it is
	 * always valid UTF-8.
	 *
	 * @param string $content Raw post content.
	 * @param int    $offset  Byte offset of the match, as returned by scan().
	 * @param int    $length  Snippet length in characters.
	 * @return string
	 */
	public static function context( $content, $offset, $length = 80 ) {
		$text   = self::mask( '#<(script|style)\b[^>]*>.*?</\1>|<[^>]*>#is', (string) $content );
		$offset = max( 0, min( (int) $offset, strlen( $text ) ) );
		$half   = (int) floor( $length / 2 );
		$before = self::squash( substr( $text, 0, $offset ) );
		$after  = self::squash( substr( $text, $offset ) );
		$before = ltrim( mb_substr( $before, max( 0, mb_strlen( $before, 'UTF-8' ) - $half ), null, 'UTF-8' ) );
		$after  = rtrim( mb_substr( $after, 0, $length - mb_strlen( $before, 'UTF-8' ), 'UTF-8' ) );
		return $before . $after;
	}

	/**
	 * Replace every match of $pattern with the same number of spaces.
	 *
	 * @param string $pattern PCRE pattern.
	 * @param string $text    Text to mask.
	 * @return string Text of identical byte length.
	 */
	private static function mask( $pattern, $text ) {
		$masked = preg_replace_callback( $pattern, function ( $m ) { return str_repeat( ' ', strlen( $m[0] ) ); }, $text );
		return null === $masked ? $text : $masked;
	}

	/**
	 * Collapse runs of whitespace into one space, dropping invalid UTF-8.
	 *
	 * @param string $text Text.
	 * @return string
	 */
	private static function squash( $text ) {
		if ( ! preg_match( '//u', $text ) ) {
			$text = function_exists( 'mb_convert_encoding' ) ? mb_convert_encoding( $text, 'UTF-8', 'UTF-8' ) : preg_replace( '/[\x80-\xFF]/', '?', $text );
		}
		return (string) preg_replace( '/\s+/u', ' ', $text );
	}
}
