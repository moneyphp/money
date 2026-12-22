<?php

declare(strict_types=1);

namespace Money\Parser;

use Money\Currencies\BitcoinCurrencies;
use Money\Currencies\CurrencyList;
use Money\Currency;
use Money\Exception\ParserException;
use Money\Money;
use Money\MoneyParser;

use function str_replace;
use function strpos;

/**
 * Parses Bitcoin currency to Money.
 */
final class BitcoinMoneyParser implements MoneyParser
{
    public function __construct(private readonly int $fractionDigits)
    {
    }

    public function parse(string $money, Currency|null $fallbackCurrency = null): Money
    {
        if (strpos($money, BitcoinCurrencies::SYMBOL) === false) {
            throw new ParserException('Value cannot be parsed as Bitcoin');
        }

        $currency   = $fallbackCurrency ?? new Currency(BitcoinCurrencies::CODE);
        $currencies = new CurrencyList([$currency->getCode() => $this->fractionDigits]);
        $decimal    = str_replace(BitcoinCurrencies::SYMBOL, '', $money);

        return (new DecimalMoneyParser($currencies))->parse($decimal, $currency);
    }
}
