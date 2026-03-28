<?php

declare(strict_types=1);

namespace ExchangeRate\Contract;

/**
 * 汇率接口
 */
interface RateInterface
{
    /**
     * 获取所有汇率
     *
     * @param string $baseCurrency
     *
     * @return array<string, float>
     */
    public function getRates(string $baseCurrency = 'USD'): array;

    /**
     * 获取指定货币的汇率
     *
     * @param string $currency
     * @param string $baseCurrency
     *
     * @return float|null
     */
    public function getRate(string $currency, string $baseCurrency = 'USD'): float|null;
}