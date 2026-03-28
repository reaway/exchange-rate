<?php

use ExchangeRate\Rate;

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

$rate = new Rate($config);
dump($rate->getRates('CNH'));
//dump($rate->source('exchange_rate_api')->getRates('CNH'));
dump($rate);