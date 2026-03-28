<?php

declare(strict_types=1);

namespace ExchangeRate\Source;

use RuntimeException;
use ExchangeRate\Abstract\RateAbstract;

/**
 * CurrencyLayer API 汇率获取类
 *
 * 该类用于从 currencylayer.com 获取实时汇率数据。
 * CurrencyLayer的免费版仅支持以USD为基准货币的汇率查询。
 * 支持延迟加载，首次获取数据时会自动发起 API 请求。
 *
 * @see https://currencylayer.com/documentation
 */
class CurrencyLayer extends RateAbstract
{
    /** API 基础 URL */
    private const API_BASE_URL = 'https://api.currencylayer.com';

    /** 配置参数 */
    protected array $config = [
        'access_key' => '', // API访问密钥
        'endpoint' => 'live', // API端点，默认为'live'（实时汇率）
    ];

    /**
     * 从API获取原始数据
     *
     * 如果尚未获取数据，会发起HTTP请求获取最新汇率。
     *
     * @return array API返回的原始响应数据
     * @throws RuntimeException 当API请求失败、返回错误或数据解析失败时抛出
     */
    public function fetchData(): array
    {
        $url = sprintf(
            '%s/%s?access_key=%s&source=%s',
            self::API_BASE_URL,
            $this->config['endpoint'],
            $this->config['access_key'],
            $this->baseCurrency
        );

        $response = json_decode($this->httpClient->get($url)['body'], true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new RuntimeException('JSON decode error: ' . json_last_error_msg());
        }

        $this->parseResponse($response);
        return $response;
    }

    /**
     * 解析API响应数据
     *
     * CurrencyLayer返回的汇率格式为 "USDXXX": rate，
     * 本方法会自动去除 "USD" 前缀，只保留货币代码。
     *
     * @param array $response API返回的原始数据
     *
     * @return void
     * @throws RuntimeException 当API返回错误或缺少汇率数据时抛出
     */
    private function parseResponse(array $response): void
    {
        if (!empty($response['error'])) {
            $errorInfo = $response['error'];
            $errorCode = $errorInfo['code'] ?? 'unknown';
            $errorMsg = $errorInfo['info'] ?? 'Unknown error';
            throw new RuntimeException("API error [{$errorCode}]: {$errorMsg}");
        }

        if (empty($response['quotes'])) {
            throw new RuntimeException('No exchange rates found in response');
        }

        // CurrencyLayer 返回格式为 "USDXXX": rate，需要去除 USD 前缀
        $this->rates = [];
        foreach ($response['quotes'] as $key => $rate) {
            $currencyCode = substr($key, 3);
            $this->rates[$currencyCode] = (float)$rate;
        }
    }
}
