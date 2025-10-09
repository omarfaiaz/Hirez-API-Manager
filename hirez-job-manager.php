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



define('JOB_MANANGER_DEVELOPMENT', true);
define('JOB_MANAGER_URL', plugin_dir_url(__FILE__));
define('JOB_MANAGER_PATH', trailingslashit(plugin_dir_path(__FILE__)));

if (JOB_MANANGER_DEVELOPMENT) {
    define('JOB_MANAGER_VERSION', time());
} else {
    $plugin_data = get_plugin_data(__FILE__);
    define('JOB_MANAGER_VERSION', $plugin_data['Version']);
}


if (class_exists('Hirez\JobManager\Core\HJM')) {
    new Hirez\JobManager\Core\HJM(__FILE__);
} else {
    add_action('admin_notices', function () {
        echo '<div class="notice notice-error"><p><strong>Hirez Job Manager:</strong> Plugin dependencies not found. Please run <code>composer install</code> or contact your administrator.</p></div>';
    });
}
