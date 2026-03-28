<?php

declare(strict_types=1);

namespace ExchangeRate\Abstract;

use RuntimeException;
use ExchangeRate\Contract\RateInterface;
use CurlClient\CurlClient;

/**
 * 汇率接口
 */
abstract class RateAbstract implements RateInterface
{
    /** HTTP客户端 */
    protected CurlClient $httpClient;

    /** 基准货币代码（如 USD、EUR） */
    protected string|null $baseCurrency = 'USD';

    /** 汇率数据缓存，键为货币代码，值为汇率 */
    protected array|null $rates = null;

    /** 配置参数 */
    protected array $config = [];

    /**
     * 构造函数
     *
     * @param array $config 配置参数，默认为空数组
     */
    public function __construct(CurlClient $httpClient, array $config = [])
    {
        $this->httpClient = $httpClient;
        $this->config = array_merge($this->config, $config);
    }

    /**
     * 从API获取最新汇率数据
     *
     * @return array 原始 API 响应数据
     */
    abstract protected function fetchData(): array;

    /**
     * 获取基准货币代码
     *
     * @return string 基准货币代码（如 USD），如果尚未获取数据则返回 null
     */
    public function getBaseCurrency(): string
    {
        return $this->baseCurrency;
    }

    /**
     * 设置基准货币代码
     *
     * @param string $baseCurrency 基准货币代码（如 USD、EUR），不区分大小写
     * @return static
     */
    public function setBaseCurrency(string $baseCurrency): static
    {
        $baseCurrency = strtoupper($baseCurrency);

        if ($baseCurrency != $this->baseCurrency) {
            $this->baseCurrency = $baseCurrency;
            $this->rates = null;
        }

        return $this;
    }

    /**
     * 获取所有汇率
     *
     * 如果尚未获取数据，会自动调用fetchData()获取。
     *
     * @param string $baseCurrency 基准货币代码（如 USD、EUR），不区分大小写
     *
     * @return array<string, float> 所有货币的汇率值（相对于基准货币）
     * @throws RuntimeException 当获取汇率数据时发生错误时抛出
     */
    public function getRates(string $baseCurrency = 'USD'): array
    {
        if (!empty($baseCurrency)) {
            $this->setBaseCurrency($baseCurrency);
        }

        if ($this->rates === null) {
            $this->fetchData();
        }

        return $this->rates ?? [];
    }

    /**
     * 获取指定货币的汇率
     *
     * @param string $currency 货币代码（如 EUR、CNY、JPY），不区分大小写
     * @param string $baseCurrency 基准货币代码（如 USD、EUR），不区分大小写
     *
     * @return float|null 汇率值（相对于基准货币），如果货币不存在则返回 null
     * @throws RuntimeException 当获取汇率数据时发生错误时抛出
     */
    public function getRate(string $currency, string $baseCurrency = 'USD'): float|null
    {
        $currency = strtoupper($currency);
        if ($currency == strtoupper($this->baseCurrency)) {
            return 1;
        }

        $rates = $this->getRates($baseCurrency);
        return $rates[$currency] ?? null;
    }
}