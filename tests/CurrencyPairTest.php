<?php

declare(strict_types=1);

namespace Tests\Money;

use InvalidArgumentException;
use Money\Currency;
use Money\CurrencyPair;
use PHPUnit\Framework\TestCase;

use function json_encode;

/** @covers \Money\CurrencyPair */
final class CurrencyPairTest extends TestCase
{
    /**
     * @test
     */
    public function itProvidesGetters(): void
    {
        $pair = new CurrencyPair(
            new Currency('USD'),
            new Currency('EUR'),
            '1.0'
        );

        self::assertEquals('USD', $pair->getBaseCurrency()->getCode());
        self::assertEquals('EUR', $pair->getCounterCurrency()->getCode());
        self::assertEquals('1.0', $pair->getConversionRatio());
    }

    /**
     * @test
     */
    public function itProvidesEquality(): void
    {
        $pair1 = new CurrencyPair(
            new Currency('USD'),
            new Currency('EUR'),
            '1.0'
        );

        self::assertTrue($pair1->equals(new CurrencyPair(
            new Currency('USD'),
            new Currency('EUR'),
            '1.0'
        )));
        self::assertFalse($pair1->equals(new CurrencyPair(
            new Currency('USD'),
            new Currency('EUR'),
            '2.0'
        )));
    }

    /**
     * @test
     */
    public function itConvertsToJson(): void
    {
        $pair = new CurrencyPair(
            new Currency('USD'),
            new Currency('EUR'),
            '1.0'
        );

        self::assertEquals('{"baseCurrency":"USD","counterCurrency":"EUR","ratio":"1.0"}', json_encode($pair));
    }

    /**
     * @test
     */
    public function itCanBeCreatedWithAnIsoString(): void
    {
        $pair = CurrencyPair::createFromIso('EUR/USD 1.2500');
        self::assertEquals('EUR', $pair->getBaseCurrency()->getCode());
        self::assertEquals('USD', $pair->getCounterCurrency()->getCode());
        self::assertEquals('1.2500', $pair->getConversionRatio());
    }

    /**
     * @test
     * @dataProvider invalidIsoStrings
     */
    public function itRejectsIsoStringsWithExtraCharacters(string $iso): void
    {
        $this->expectException(InvalidArgumentException::class);

        CurrencyPair::createFromIso($iso);
    }

    /** @return iterable<string, array{string}> */
    public static function invalidIsoStrings(): iterable
    {
        yield 'leading characters' => ['xEUR/USD 1.2500'];
        yield 'four-letter base currency' => ['EURO/USD 1.2500'];
        yield 'trailing characters' => ['EUR/USD 1.2500garbage'];
        yield 'second decimal point' => ['EUR/USD 1.25.5'];
        yield 'exponent notation' => ['EUR/USD 1e3'];
        yield 'trailing newline' => ["EUR/USD 1.2500\n"];
    }
}
