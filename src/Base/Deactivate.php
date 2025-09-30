<?php

/**
 * Deactivate
 * This class handles the deactivation of the plugin.
 * It flushes the rewrite rules to remove any custom post types or endpoints.
 * 
 */


namespace Hirez\JobManager\Base;

if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly
}


class Deactivate
{

    public static function deactivate()
    {
        flush_rewrite_rules();
    }
}
