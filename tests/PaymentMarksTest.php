<?php
/**
 * The marks.
 *
 * @package SugarCommerce\PaymentMarks
 */

declare( strict_types=1 );

namespace SugarCommerce\PaymentMarks\Tests;

use PHPUnit\Framework\TestCase;
use SugarCommerce\PaymentMarks\PaymentMarks;

/**
 * Every mark is there, named as Stripe names it, and drawn to one grid in
 * the text's colour.
 */
final class PaymentMarksTest extends TestCase {

	public function test_the_marks_are_named_as_stripe_names_them(): void {
		$this->assertSame(
			[ 'amex', 'apple_pay', 'google_pay', 'link', 'mastercard', 'paypal', 'visa' ],
			PaymentMarks::names()
		);
	}

	public function test_a_mark_is_found_by_its_name_and_nothing_else_is(): void {
		$this->assertStringEndsWith( '/assets/marks/visa.svg', PaymentMarks::file( 'visa' ) );
		$this->assertSame( PaymentMarks::file( 'visa' ), PaymentMarks::file( ' VISA ' ) );
		$this->assertTrue( PaymentMarks::has( 'apple_pay' ) );

		foreach ( [ '', 'discover', '../marks/visa', 'visa.svg', 'Visa Card' ] as $name ) {
			$this->assertSame( '', PaymentMarks::file( $name ), $name );
			$this->assertFalse( PaymentMarks::has( $name ), $name );
		}
	}

	public function test_every_mark_is_one_grid_in_the_text_colour(): void {
		foreach ( PaymentMarks::files() as $name => $path ) {
			$svg = (string) file_get_contents( $path );

			$this->assertStringContainsString( 'viewBox="0 0 24 24"', $svg, $name );
			$this->assertStringContainsString( 'currentColor', $svg, $name );
			$this->assertStringNotContainsString( '<script', $svg, $name );
			$this->assertDoesNotMatchRegularExpression( '/fill="#/', $svg, $name );
		}
	}
}
