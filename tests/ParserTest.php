<?php
/**
 * Tests for BSF_Parser.
 *
 * @package BrokenShortcodeFinder
 */

use PHPUnit\Framework\TestCase;

final class ParserTest extends TestCase {
	public function test_registered_shortcode_is_classified_registered() {
		$results = BSF_Parser::scan( 'Hello [gallery]', array( 'gallery' ) );
		$this->assertCount( 1, $results );
		$this->assertSame( 'registered', $results[0]['classification'] );
	}

	public function test_unregistered_shortcode_is_classified_unregistered() {
		$results = BSF_Parser::scan( 'Hello [totally_missing]', array( 'gallery' ) );
		$this->assertCount( 1, $results );
		$this->assertSame( 'unregistered', $results[0]['classification'] );
		$this->assertSame( 'totally_missing', $results[0]['name'] );
	}

	public function test_unclosed_bracket_is_classified_malformed() {
		$results = BSF_Parser::scan( 'Hello [gallery', array( 'gallery' ) );
		$this->assertCount( 1, $results );
		$this->assertSame( 'malformed', $results[0]['classification'] );
	}

	public function test_attributes_and_closing_tags_are_parsed() {
		$results = BSF_Parser::scan( '[old_slider id="3" speed="fast"]Hi[/old_slider]', array() );
		$this->assertCount( 2, $results );
		$this->assertSame( '[old_slider id="3" speed="fast"]', $results[0]['raw'] );
		$this->assertSame( '[/old_slider]', $results[1]['raw'] );
		$this->assertSame( 'old_slider', $results[1]['name'] );
	}

	public function test_code_block_content_is_ignored() {
		$this->assertCount( 0, BSF_Parser::scan( '<pre>[not_real]</pre>', array() ) );
		$this->assertCount( 0, BSF_Parser::scan( 'Use <code class="x">[not_real]</code> like so', array() ) );
	}

	public function test_script_and_style_content_is_ignored() {
		$this->assertCount( 0, BSF_Parser::scan( '<script>var a = items[index];</script>', array() ) );
		$this->assertCount( 0, BSF_Parser::scan( '<style>input[type] { color: red }</style>', array() ) );
	}

	public function test_double_bracket_escape_is_ignored() {
		$this->assertCount( 0, BSF_Parser::scan( 'Example: [[gallery]]', array( 'gallery' ) ) );
	}

	public function test_shortcode_name_matching_is_case_insensitive() {
		$results = BSF_Parser::scan( '[Gallery]', array( 'gallery' ) );
		$this->assertCount( 1, $results );
		$this->assertSame( 'registered', $results[0]['classification'] );
	}

	public function test_offsets_point_into_original_content_after_skipped_blocks() {
		$content = '<pre>[sample]</pre> text [[escaped]] then [old_slider id="3"]';
		$results = BSF_Parser::scan( $content, array() );
		$this->assertCount( 1, $results );
		$this->assertSame( '[old_slider id="3"]', substr( $content, $results[0]['offset'], strlen( $results[0]['raw'] ) ) );
	}

	/**
	 * Regression: offsets come from the raw content, but the snippet used to be
	 * cut from tag-stripped text, so it was empty or pointed at the wrong place.
	 */
	public function test_context_contains_the_token_in_html_content() {
		$content = '<p><strong>Welcome</strong> to our <a href="https://example.com/a-very-long-url">store</a>.</p>'
			. '<pre>[code sample]</pre><p>Lots of intro text before the token.</p><p>[old_slider id="3"]</p><p>After.</p>';
		$results = BSF_Parser::scan( $content, array() );
		$this->assertCount( 1, $results );
		$context = BSF_Parser::context( $content, $results[0]['offset'] );
		$this->assertStringContainsString( '[old_slider id="3"]', $context );
		$this->assertStringNotContainsString( '<', $context );
	}

	/**
	 * Regression: byte-based substr() could cut a multibyte character in half,
	 * producing invalid UTF-8 that esc_html() turns into an empty string.
	 */
	public function test_context_is_valid_utf8_for_multibyte_text() {
		$content = str_repeat( 'é', 50 ) . ' [old_slider] ' . str_repeat( 'ü', 50 );
		$results = BSF_Parser::scan( $content, array() );
		$context = BSF_Parser::context( $content, $results[0]['offset'] );
		$this->assertSame( 1, preg_match( '//u', $context ) );
		$this->assertStringContainsString( '[old_slider]', $context );
		$this->assertLessThanOrEqual( 80, mb_strlen( $context, 'UTF-8' ) );
	}

	public function test_context_collapses_whitespace_and_respects_length() {
		$content = "Line one\n\n\t  [broken]   line   two " . str_repeat( 'x', 200 );
		$results = BSF_Parser::scan( $content, array() );
		$context = BSF_Parser::context( $content, $results[0]['offset'], 30 );
		$this->assertStringStartsWith( 'Line one [broken] line two', $context );
		$this->assertSame( 30, mb_strlen( $context, 'UTF-8' ) );
	}

	public function test_context_handles_offset_past_end() {
		$this->assertSame( 'short', BSF_Parser::context( 'short', 999 ) );
	}

	public function test_findings_skip_registered_tokens() {
		$this->assertCount( 0, BSF_Parser::findings( '[gallery ids="1"]', array( 'gallery' ) ) );
	}

	/**
	 * Regression: every enclosing shortcode used to be reported twice, once
	 * for [name] and once for [/name], doubling the findings list.
	 */
	public function test_findings_report_enclosing_shortcode_once() {
		$findings = BSF_Parser::findings( '[button url="/shop"]Shop[/button] and [tooltip]x[/tooltip]', array() );
		$this->assertSame( array( 'button', 'tooltip' ), array_column( $findings, 'name' ) );
	}

	public function test_findings_report_orphan_closing_tag() {
		$findings = BSF_Parser::findings( 'Leftover text[/old_slider] here', array() );
		$this->assertCount( 1, $findings );
		$this->assertSame( '/old_slider', $findings[0]['name'] );
		$this->assertSame( 'unregistered', $findings[0]['classification'] );
	}

	public function test_findings_keep_malformed_registered_shortcode() {
		$findings = BSF_Parser::findings( '<p>[caption id="attachment_12" width="600" Our bench</p>', array( 'caption' ) );
		$this->assertCount( 1, $findings );
		$this->assertSame( 'malformed', $findings[0]['classification'] );
	}
}
