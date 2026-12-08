<?php
/**
 * The marks of the ways people pay.
 *
 * @package     SugarCommerce\PaymentMarks
 * @copyright   Copyright (c) 2026, ArrayPress Limited
 * @license     GPL-2.0-or-later
 * @since       1.0.0
 */

declare( strict_types=1 );

namespace SugarCommerce\PaymentMarks;

/**
 * One SVG a mark, in `assets/marks/`: a 24 grid, one shape, filled with
 * `currentColor`, so a mark is drawn in the colour of the text around it --
 * "Visa ···· 4242" on a receipt, a wallet beside an order's total.
 *
 * A mark is named as Stripe names the card brand or the wallet: `visa`,
 * `mastercard`, `amex`, `apple_pay`, `google_pay`, `link`; and `paypal`.
 * Which mark an order shows is the shop's decision, made from what its
 * gateway said; this only has the pictures. The shapes are Simple Icons'
 * (CC0), but Link's, which is drawn here; the marks themselves are their
 * owners' trademarks.
 *
 * Nothing here prints: a caller hands the files to its own icon renderer
 * (a field kit icon set, say), which cleans and draws them.
 *
 * @since 1.0.0
 */
final class PaymentMarks {

	/**
	 * What a mark's name may be.
	 *
	 * @since 1.0.0
	 */
	private const string NAME = '/^[a-z0-9][a-z0-9_-]*$/';

	/**
	 * The folder the marks are in.
	 *
	 * @return string An absolute path, no trailing slash.
	 * @since 1.0.0
	 */
	public static function dir(): string {
		return dirname( __DIR__ ) . '/assets/marks';
	}

	/**
	 * Every mark, by name.
	 *
	 * @return array<string, string> Name => the file's path, sorted by name.
	 * @since 1.0.0
	 */
	public static function files(): array {
		$files = [];

		foreach ( glob( self::dir() . '/*.svg' ) ?: [] as $path ) {
			$files[ basename( $path, '.svg' ) ] = $path;
		}

		ksort( $files );

		return $files;
	}

	/**
	 * The marks' names.
	 *
	 * @return array<int, string> `amex`, `apple_pay`, …, `visa`.
	 * @since 1.0.0
	 */
	public static function names(): array {
		return array_keys( self::files() );
	}

	/**
	 * Whether there is a mark of that name.
	 *
	 * @param string $name A mark: `visa`.
	 *
	 * @return bool
	 * @since 1.0.0
	 */
	public static function has( string $name ): bool {
		return '' !== self::file( $name );
	}

	/**
	 * One mark's file.
	 *
	 * @param string $name A mark: `visa`.
	 *
	 * @return string Its path; '' for none.
	 * @since 1.0.0
	 */
	public static function file( string $name ): string {
		$name = strtolower( trim( $name ) );

		if ( 1 !== preg_match( self::NAME, $name ) ) {
			return '';
		}

		$path = self::dir() . '/' . $name . '.svg';

		return is_readable( $path ) ? $path : '';
	}
}
