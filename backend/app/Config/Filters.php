<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Filters extends BaseConfig
{
    public $aliases = [
        'cors'   => \App\Filters\CORSFilter::class,
        'auth'   => \App\Filters\AuthFilter::class,
    ];

    public $globals = [
        'before' => [
            'cors',
        ],
        'after' => [
        ],
    ];

    public $methods = [];

    public $filters = [];
}
