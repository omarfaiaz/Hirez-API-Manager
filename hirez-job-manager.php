<?php


/**
 * Plugin Name: Hirez Job Manager
 * Plugin URI: https://hirez.io
 * Description: A job manager plugin for WordPress.
 * Version: 1.0.0
 * Author: The Peachtreemed Team
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: hirez-job-manager
 */


defined('ABSPATH') || die;


if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}

use Hirez\JobManager\Core\HJM;

$is_development = false;

define('JOB_MANAGER_URL', plugin_dir_url(__FILE__));
define('JOB_MANAGER_PATH', trailingslashit(plugin_dir_path(__FILE__)));
if ($is_development) {
    define('JOB_MANAGER_VERSION', time());
} else {
    $plugin_data = get_plugin_data(__FILE__);
    define('JOB_MANAGER_VERSION', $plugin_data['Version']);
}


new HJM(__FILE__);
