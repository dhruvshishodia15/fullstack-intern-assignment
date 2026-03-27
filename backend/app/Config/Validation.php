<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Validation extends BaseConfig
{
    public $ruleSets = [
        \CodeIgniter\Validation\StrictRules\CreditCardRules::class,
        \CodeIgniter\Validation\StrictRules\FileRules::class,
        \CodeIgniter\Validation\StrictRules\FormatRules::class,
        \CodeIgniter\Validation\StrictRules\Rules::class,
    ];

    public $templates = [
        'list'   => 'CodeIgniter\Validation\Views\list',
        'single' => 'CodeIgniter\Validation\Views\single',
    ];

    public $groups = [];

    public $errorPrefix = 'Error: ';
    public $errorSuffix = '';
    public $listErrors = true;
    public $listTagOpen = '<ul>';
    public $listTagClose = '</ul>';
    public $fieldTagOpen = '<li>';
    public $fieldTagClose = '</li>';
    public $stringTemplateFieldValue = '{field} = {value}';
    public $stringTemplateFieldLabel = '{field}';
    public $stringTemplateFieldError = '{field}';
}
