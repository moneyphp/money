Getting started
===============

Instantiation
-------------

All amounts are represented in the smallest unit (eg. cents), so USD 5.00 is written as

.. code-block:: php

    use Money\Currency;
    use Money\Money;

    $fiver = new Money(500, new Currency('USD'));
    // or shorter:
    $fiver = Money::USD(500);

See :doc:`features/parsing` for additional ways to instantiate a Money object from strings.

Accepted integer values
-----------------------
The Money object only supports integer(ish) values on instantiation. The following is (not) supported. When a
non-supported value is passed a `\InvalidArgumentException` will be thrown.

.. code-block:: php

    use Money\Currency;
    use Money\Money;

    // int is accepted
    $fiver = new Money(500, new Currency('USD'));

    // string is accepted if integer
    $fiver = new Money('500', new Currency('USD'));

    // string is accepted if fractional part is zero
    $fiver = new Money('500.00', new Currency('USD'));

    // leading zero's are not accepted
    $fiver = new Money('00500', new Currency('USD'));

    // multiple zero's are not accepted
    $fiver = new Money('000', new Currency('USD'));



Unit prices with fractional minor units
---------------------------------------

A CHF amount in ``Money`` counts whole centimes. If a unit price includes
fractions of a centime, keep it as a decimal string until you calculate
the line total. Mixing different scales under the same currency code
can silently give incorrect sums.

This example uses PHP 8.4 or later with BCMath. It assumes a non-negative
CHF price with at most three decimal places and a non-negative whole
quantity, both supplied as strings. Three decimal places therefore keep
the product exact. Convert the total to centimes and round once to the
nearest integer, rounding an exact half up.

.. code-block:: php

    use Money\Money;

    function lineTotal(string $price, string $quantity): Money
    {
        $chf = bcmul($price, $quantity, 3);
        $centimes = bcmul($chf, '100', 1);
        return Money::CHF(bcround($centimes, 0, \RoundingMode::HalfAwayFromZero));
    }

    lineTotal('1.234', '10')->getAmount(); // '1234' (CHF 12.34)
    lineTotal('1.235', '3')->getAmount();  // '371'  (CHF 3.71)

The second line totals CHF 3.705, exactly 370.5 centimes. Rounding each
item first would give CHF 1.24 × 3 = CHF 3.72. Choose the rounding stage
and mode required by your application. This example assumes no cash
rounding and prescribes no tax or payment rules.

Installation
------------

Install the library using composer. Execute the following command in your command line.

.. code-block:: bash

    $ composer require moneyphp/money



Upgrading 3 to 4
----------------

Many changes were introduced in version 4 of the library, see the
[CHANGELOG](https://github.com/moneyphp/money/blob/master/CHANGELOG.md).
