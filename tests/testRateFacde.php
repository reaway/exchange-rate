<?php

use ExchangeRate\Facade\RateFacade;
use Think\Component\Config\Facade\ConfigFacade;

require dirname(__DIR__) . '/vendor/autoload.php';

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

dump(RateFacade::getRates('CNY'));
//dump(RateFacade::source('exchange_rate_api')->getRates('CNH'));