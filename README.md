# SugarCommerce Payment Marks

The marks of the ways people pay -- Visa, Mastercard, American Express,
PayPal, Apple Pay, Google Pay and Link -- one SVG each, for a receipt, a
checkout or an order screen.

## What it does

Each mark is a file in `assets/marks/`, on a 24 grid, one shape filled with
`currentColor`: drawn inline it takes the colour of the text around it, so
"Visa ···· 4242" reads as one line in light and dark alike. A mark is named
as Stripe names the card brand or the wallet (`visa`, `mastercard`, `amex`,
`apple_pay`, `google_pay`, `link`), and `paypal`.

The package has the pictures and nothing else. Which mark an order shows is
the shop's decision, made from what its gateway said, and printing is the
caller's icon renderer's job -- it reads the file, cleans it and draws it.

## Installation

```bash
composer require sugarcommerce/payment-marks
```

## Usage

```php
use SugarCommerce\PaymentMarks\PaymentMarks;

PaymentMarks::names();         // [ 'amex', 'apple_pay', …, 'visa' ]
PaymentMarks::files();         // [ 'amex' => '/…/assets/marks/amex.svg', … ]
PaymentMarks::file( 'visa' );  // '/…/assets/marks/visa.svg'; '' for none
PaymentMarks::has( 'paypal' ); // true
PaymentMarks::dir();           // the folder
```

A name is lower case letters, digits, `_` and `-`; anything else (a path, a
file name) is no mark.

Handed to a field kit icon set, so they are cleaned and drawn like any other
icon (SugarCart's `payment/visa`):

```php
use SugarCommerce\Fields\Icons\Icons;

Icons::register( 'payment', [
	'label'  => 'Payment marks',
	'source' => static fn(): array => PaymentMarks::files(),
	'picker' => false,
] );
```

## The marks

The shapes are [Simple Icons](https://simpleicons.org/)' (CC0), but Link's,
which is drawn here. The marks
are trademarks of their owners and are shown only to say how somebody paid.

## Requirements

- PHP 8.3 or later

## License

GPL-2.0-or-later
