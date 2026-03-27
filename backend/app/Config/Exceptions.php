<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\Honeypot;

class Exceptions extends BaseConfig
{
    public $errorHandler = \CodeIgniter\Debug\ExceptionHandler::class;

    public function __construct()
    {
        parent::__construct();
    }
}
