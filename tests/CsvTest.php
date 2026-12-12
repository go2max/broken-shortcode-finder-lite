<?php
/**
 * Tests for BSF_Csv.
 *
 * @package BrokenShortcodeFinder
 */

use PHPUnit\Framework\TestCase;

final class CsvTest extends TestCase {
	public function test_formula_like_cells_are_neutralised() {
		$this->assertSame( "'=HYPERLINK(\"http://x\")", BSF_Csv::cell( '=HYPERLINK("http://x")' ) );
		$this->assertSame( "'+1", BSF_Csv::cell( '+1' ) );
		$this->assertSame( "'-2", BSF_Csv::cell( '-2' ) );
		$this->assertSame( "'@SUM(A1)", BSF_Csv::cell( '@SUM(A1)' ) );
		$this->assertSame( "'\tx", BSF_Csv::cell( "\tx" ) );
	}

	public function test_plain_cells_are_unchanged() {
		$this->assertSame( 'Hello world', BSF_Csv::cell( 'Hello world' ) );
		$this->assertSame( '', BSF_Csv::cell( '' ) );
		$this->assertSame( 42, BSF_Csv::cell( 42 ) );
	}

	public function test_row_orders_columns_like_headers() {
		$row = array( 'post_id' => 7, 'title' => '=cmd', 'status' => 'publish', 'name' => 'old_slider', 'classification' => 'unregistered', 'context' => 'x [old_slider] y' );
		$this->assertSame( array( 7, "'=cmd", 'publish', 'old_slider', 'unregistered', 'x [old_slider] y' ), BSF_Csv::row( $row ) );
		$this->assertCount( count( BSF_Csv::HEADERS ), BSF_Csv::row( $row ) );
	}

	public function test_put_writes_rfc4180_csv() {
		$handle = fopen( 'php://memory', 'w+' );
		BSF_Csv::put( $handle, array( 1, 'Say "hi"', 'C:\\path\\' ) );
		rewind( $handle );
		$this->assertSame( "1,\"Say \"\"hi\"\"\",C:\\path\\\n", stream_get_contents( $handle ) );
		fclose( $handle );
	}
}
