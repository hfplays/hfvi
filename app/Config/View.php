<?php

namespace Config;

use CodeIgniter\Config\View as BaseView;

class View extends BaseView
{
    /**
     * @var list<string>
     */
    public $filters = [];

    /**
     * @var array<string, callable|list<string>|string>
     */
    public $plugins = [];

    /**
     * @var list<class-string>
     */
    public array $decorators = [];
}
