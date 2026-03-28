<?php
declare(strict_types=1);

namespace ExchangeRate;

use think\helper\Arr;
use Think\Component\Manager\Manager;
use Think\Component\Config\Config;
use ExchangeRate\Abstract\RateAbstract;

/**
 * 汇率查询类
 *
 * 该类用于查询与其他货币的汇率。
 *
 * @method string getBaseCurrency() 获取基准货币代码
 * @method array fetchData() 获取数据源响应内容
 * @method array getRates(string $baseCurrency = 'USD') 获取所有汇率数据
 * @method float|null getRate(string $currency, string $baseCurrency = 'USD') 获取指定货币的汇率
 */
class Rate extends Manager
{
    // 驱动的命名空间
    protected $namespace = '\\ExchangeRate\\Source\\';

    // 配置
    protected $config = [
        'default' => 'currency_layer',
        'sources' => [
            'currency_layer' => [
                'access_key' => '', // API访问密钥
            ],
            'exchange_rate_api' => [
                'access_key' => '', // API访问密钥
            ],
        ],
    ];

    public static function __make(Config $config)
    {
        return new static($config->get('rate'));
    }

    /**
     * 获取默认驱动名称
     *
     * @return string|null 默认驱动名称
     */
    public function getDefaultDriver(): string|null
    {
        return $this->config['default'];
    }

    /**
     * 获取驱动配置
     *
     * @param string $source 驱动名称
     * @param string|null $name 配置项名称
     * @param mixed|null $default 默认值
     *
     * @return array|null 驱动配置
     */
    public function getSourceConfig(string $source, string|null $name = null, mixed $default = null): array|null
    {
        if (!key_exists($source, $this->config['sources'])) {
            return null;
        }

        return Arr::get($this->config['sources'][$source], $name, $default);
    }

    /**
     * 设置默认驱动
     *
     * @param string|null $name 驱动名称
     *
     * @return RateAbstract 驱动实例
     */
    public function source(string|null $name = null): RateAbstract
    {
        return $this->driver($name);
    }

    /**
     * 解析驱动配置
     *
     * @param string $name 驱动名称
     *
     * @return array|null 驱动配置
     */
    protected function resolveConfig(string $name): array|null
    {
        return $this->getSourceConfig($name);
    }
}