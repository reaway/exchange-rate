# Exchange Rate 汇率查询

[![PHP Version](https://img.shields.io/badge/php-%3E%3D8.1-8892BF.svg)](https://php.net/)
[![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

一个支持多数据源的 PHP 汇率查询库。

[English](README.md)

## 功能特性

- ✅ **多数据源支持** — 内置 CurrencyLayer 和 ExchangeRate-API 数据源
- ✅ **易于扩展** — 简单的驱动扩展机制，轻松添加新数据源
- ✅ **延迟加载** — 首次访问时自动获取汇率数据
- ✅ **类型安全** — 完整的 PHP 8.1+ 类型声明

## 环境要求

- PHP >= 8.1
- ext-curl

## 安装

```bash
composer require reaway/exchange-rate
```

## 使用方法

### 基础用法

```php
<?php

use ExchangeRate\Rate;

// 配置
$config = [
    'default' => 'currency_layer',
    'sources' => [
        'currency_layer' => [
            'access_key' => 'your-exchange-rate-api-key', // API访问密钥
        ],
        'exchange_rate_api' => [
            'access_key' => 'your-exchange-rate-api-key', // API访问密钥
        ],
    ],
];

// 获取 Rate 实例
$rate = new Rate($config);

// 获取所有汇率（以 USD 为基准）
$rates = $rate->getRates('USD');
// 返回: ['EUR' => 0.92, 'CNY' => 7.23, 'JPY' => 150.45, ...]

// 获取指定货币的汇率
$eurRate = $rate->getRate('EUR', 'USD');
// 返回: 0.92

// 切换数据源
$rates = $rate->source('exchange_rate_api')->getRates('USD');
```

### 使用 Facade

```php
<?php

use ExchangeRate\Facade\RateFacade;
use Think\Component\Config\Facade\ConfigFacade;

// 配置
$config = [
    'default' => 'currency_layer',
    'sources' => [
        'currency_layer' => [
            'access_key' => 'your-exchange-rate-api-key', // API访问密钥
        ],
        'exchange_rate_api' => [
            'access_key' => 'your-exchange-rate-api-key', // API访问密钥
        ],
    ],
];
ConfigFacade::set($config, 'rate');

// 获取所有汇率
$rates = Rate::getRates('USD');

// 获取指定货币的汇率
$rate = Rate::getRate('EUR', 'USD');
```

## 支持的数据源

| 数据源 | 官网 | 免费版 | 特性 |
|--------|------|--------|------|
| CurrencyLayer | [currencylayer.com](https://currencylayer.com) | ✅ | 实时汇率，支持 168 种货币 |
| ExchangeRate-API | [exchangerate-api.com](https://www.exchangerate-api.com) | ✅ | 稳定可靠，简单易用 |

## 扩展自定义数据源

通过继承 `RateAbstract` 创建新的驱动：

```php
<?php

namespace ExchangeRate\Source;

use ExchangeRate\Abstract\RateAbstract;

class MySource extends RateAbstract
{
    protected function fetchData(): array
    {
        // 实现你的 API 请求
        $url = 'https://api.example.com/rates';
        $response = $this->makeRequest($url);
        
        // 解析并返回汇率
        $this->rates = $response['rates'];
        return $response;
    }
}
```

## 开源协议

本项目采用 MIT 协议开源，详情请参见 [LICENSE](LICENSE) 文件。
