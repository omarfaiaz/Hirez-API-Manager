<?php

namespace Hirez\JobManager\Core;

if (!defined('ABSPATH')) {
    exit;
}

use Hirez\JobManager\Base\Plugin;

final class HJM
{
    private $plugin_file;

    public function __construct($plugin_file)
    {
        $this->plugin_file = $plugin_file;
        $this->init();
    }

    private function init()
    {
        if (class_exists(Plugin::class)) {
            new Plugin($this->plugin_file);
        }
    }
}
