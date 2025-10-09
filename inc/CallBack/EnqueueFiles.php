<?php


namespace Hirez\JobManager\CallBack;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Class Enqueue
 * @package Hirez\JobManager
 */
class EnqueueFiles
{


    /**
     * Enqueue scripts and styles
     *
     * @param string $hook The current admin page.
     */

    public static function admin_enqueue_scripts()
    {

        wp_enqueue_style(
            'hirez-job-manager-admin',
            JOB_MANAGER_URL . 'assets/css/admin.css',
            [],
            JOB_MANAGER_VERSION
        );

        wp_enqueue_script(
            'hirez-job-manager-admin',
            JOB_MANAGER_URL . 'assets/js/admin.js',
            ['jquery'],
            JOB_MANAGER_VERSION,
            true
        );
    }


    public static function public_enqueue_scripts()
    {
        wp_enqueue_style(
            'hirez-job-manager-public',
            JOB_MANAGER_URL . 'assets/css/app.css',
            [],
            JOB_MANAGER_VERSION
        );

        wp_enqueue_script(
            'hirez-job-manager-public',
            JOB_MANAGER_URL . 'assets/js/app.js',
            ['jquery'],
            JOB_MANAGER_VERSION,
            true
        );


        wp_localize_script(
            'hirez-job-manager-public',
            'hjm_admin_params',
            [
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce'    => wp_create_nonce('hjm_admin_nonce')
            ]
        );
    }
}
