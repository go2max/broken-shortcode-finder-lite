<?php
require_once __DIR__ . '/bootstrap.php';

class ParserTest extends BSF_Test_Case {
	public function test_registered_shortcode_is_classified_registered() {
		$results = BSF_Parser::scan( 'Hello [gallery]', array( 'gallery' ) );
		$this->assertCount( 1, $results );
		$this->assertSame( 'registered', $results[0]['classification'] );
	}

	public function test_unregistered_shortcode_is_classified_unregistered() {
		$results = BSF_Parser::scan( 'Hello [totally_missing]', array( 'gallery' ) );
		$this->assertCount( 1, $results );
		$this->assertSame( 'unregistered', $results[0]['classification'] );
	}

	public function test_unclosed_bracket_is_classified_malformed() {
		$results = BSF_Parser::scan( 'Hello [gallery', array( 'gallery' ) );
		$this->assertCount( 1, $results );
		$this->assertSame( 'malformed', $results[0]['classification'] );
	}

	public function test_code_block_content_is_ignored() {
		$results = BSF_Parser::scan( '<pre>[not_real]</pre>', array() );
		$this->assertCount( 0, $results );
	}

	public function test_double_bracket_escape_is_ignored() {
		$results = BSF_Parser::scan( 'Example: [[gallery]]', array( 'gallery' ) );
		$this->assertCount( 0, $results );
	}

	public function test_shortcode_name_matching_is_case_insensitive() {
		$results = BSF_Parser::scan( '[Gallery]', array( 'gallery' ) );
		$this->assertCount( 1, $results );
		$this->assertSame( 'registered', $results[0]['classification'] );
	}
}

$test = new ParserTest();
$failures = $test->run();
if ( $failures > 0 ) {
	fwrite( STDERR, "\n{$failures} test(s) failed.\n" );
	exit( 1 );
}
echo "\nAll tests passed.\n";
