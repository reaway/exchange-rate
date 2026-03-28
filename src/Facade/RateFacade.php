<?php

declare(strict_types=1);

namespace ExchangeRate\Facade;

use Think\Component\Facade\Facade;
use ExchangeRate\Rate;
use ExchangeRate\Abstract\RateAbstract;

/**
 * RateFacade 门面
 * @package ExchangeRate\Facade
 * @mixin Rate
 * @method static string|null getDefaultDriver() 获取默认驱动名称
 * @method static RateAbstract source(string|null $name) 获取指定驱动实例
 * @method static string getBaseCurrency() 获取基准货币代码
 * @method static array fetchData() 获取数据源响应内容
 * @method static array getRates(string $baseCurrency = 'USD') 获取所有汇率数据
 * @method static array|null getRate(string $currency, string $baseCurrency = 'USD') 获取指定货币的汇率
 */
class RateFacade extends Facade
{
    /**
     * 获取当前Facade对应类名（或者已经绑定的容器对象标识）
     * @access protected
     * @return string
     */
    protected static function getFacadeClass(): string
    {
        return Rate::class;
    }
}