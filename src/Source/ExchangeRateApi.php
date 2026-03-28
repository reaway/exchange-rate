<?php

declare(strict_types=1);

namespace ExchangeRate\Source;

use RuntimeException;
use DateTimeImmutable;
use ExchangeRate\Abstract\RateAbstract;

/**
 * ExchangeRate-API 汇率获取类
 *
 * 该类用于从 exchangerate-api.com 获取实时汇率数据。
 * 支持延迟加载，首次获取数据时会自动发起 API 请求。
 *
 * @see https://www.exchangerate-api.com/docs/standard-requests
 */
class ExchangeRateApi extends RateAbstract
{
    /** API 基础 URL */
    private const API_BASE_URL = 'https://v6.exchangerate-api.com/v6';

    /** 配置参数 */
    protected array $config = [
        'access_key' => '', // API访问密钥
    ];

    /** 最后更新时间 */
    private DateTimeImmutable|null $lastUpdate = null;

    /** 下次更新时间 */
    private DateTimeImmutable|null $nextUpdate = null;

    /**
     * 获取最后更新时间
     *
     * @return DateTimeImmutable|null 最后更新时间，如果尚未获取数据则返回 null
     */
    public function getLastUpdate(): DateTimeImmutable|null
    {
        return $this->lastUpdate;
    }

    /**
     * 获取下次更新时间
     *
     * @return DateTimeImmutable|null 下次更新时间，如果尚未获取数据则返回 null
     */
    public function getNextUpdate(): DateTimeImmutable|null
    {
        return $this->nextUpdate;
    }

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
        $url = sprintf('%s/%s/latest/%s', self::API_BASE_URL, $this->config['access_key'], $this->baseCurrency);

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
     * @param array $response API返回的原始数据
     *
     * @return void
     * @throws RuntimeException 当API返回错误结果时抛出
     */
    private function parseResponse(array $response): void
    {
        if (($response['result'] ?? '') !== 'success') {
            $error = $response['error-type'] ?? 'Unknown error';
            throw new RuntimeException("API error: {$error}");
        }

        // 确保汇率值为 float 类型
        $rawRates = $response['conversion_rates'] ?? [];
        $this->rates = [];
        foreach ($rawRates as $currency => $rate) {
            $this->rates[$currency] = (float)$rate;
        }

        if (isset($response['time_last_update_unix'])) {
            $this->lastUpdate = (new DateTimeImmutable())
                ->setTimestamp($response['time_last_update_unix']);
        }

        if (isset($response['time_next_update_unix'])) {
            $this->nextUpdate = (new DateTimeImmutable())
                ->setTimestamp($response['time_next_update_unix']);
        }
    }
}
