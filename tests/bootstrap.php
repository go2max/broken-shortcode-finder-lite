<?php
/**
 * Minimal test bootstrap. Broken Shortcode Finder has no PHPUnit/WordPress
 * test-suite installed in this environment, so these tests exercise
 * BSF_Parser directly - it has no WordPress dependencies (see the
 * BSF_TESTING guard in includes/class-bsf-parser.php) - using a tiny
 * assertion harness that needs nothing beyond the PHP CLI.
 *
 * If PHPUnit is available (e.g. `composer require --dev phpunit/phpunit`),
 * these same test files can be adapted to extend PHPUnit\Framework\TestCase
 * with minimal changes, since assertions are named to match PHPUnit's API.
 */

define( 'BSF_TESTING', true );

require_once __DIR__ . '/../includes/class-bsf-parser.php';

class BSF_Test_Case {
	private $failures = 0;
	private $ran = 0;

	public function run() {
		foreach ( get_class_methods( $this ) as $method ) {
			if ( 0 !== strpos( $method, 'test_' ) ) { continue; }
			$this->ran++;
			try {
				$this->$method();
				echo "  ok - {$method}\n";
			} catch ( Throwable $e ) {
				$this->failures++;
				echo "  FAIL - {$method}: {$e->getMessage()}\n";
			}
		}
		return $this->failures;
	}

	protected function assertSame( $expected, $actual, $message = '' ) {
		if ( $expected !== $actual ) {
			throw new Exception( $message ?: 'Expected ' . var_export( $expected, true ) . ' but got ' . var_export( $actual, true ) );
		}
	}

	protected function assertCount( $expected, $actual, $message = '' ) {
		$this->assertSame( $expected, count( $actual ), $message ?: "Expected count {$expected}, got " . count( $actual ) );
	}

	protected function assertTrue( $actual, $message = '' ) {
		if ( true !== $actual ) { throw new Exception( $message ?: 'Expected true' ); }
	}
}
