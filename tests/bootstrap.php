<?php
/**
 * PHPUnit bootstrap. The parser and CSV helpers have no WordPress
 * dependency (see the BSF_TESTING guard), so no WordPress install is needed.
 *
 * @package BrokenShortcodeFinder
 */

define( 'BSF_TESTING', true );

if ( file_exists( dirname( __DIR__ ) . '/vendor/autoload.php' ) ) {
	require_once dirname( __DIR__ ) . '/vendor/autoload.php';
}
require_once dirname( __DIR__ ) . '/includes/class-bsf-parser.php';
require_once dirname( __DIR__ ) . '/includes/class-bsf-csv.php';
