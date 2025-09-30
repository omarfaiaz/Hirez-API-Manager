<?php

/**
 * Activate
 * This class handles the activation of the plugin.
 * It creates the necessary database table and flushes rewrite rules.
 */

namespace Hirez\JobManager\Base;

if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

class Activate
{
    public static function activate()
    {
        flush_rewrite_rules();
    }
}
