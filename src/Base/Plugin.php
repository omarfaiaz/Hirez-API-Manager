<?php


namespace Hirez\JobManager\Base;

use Hirez\JobManager\Base\Activate;
use Hirez\JobManager\Base\Deactivate;
use Hirez\JobManager\CallBack\EnqueueFiles;
use Hirez\JobManager\Admin\Menu;
use Hirez\JobManager\Admin\RegisterMenu;
use Hirez\JobManager\CallBack\ShortCode\DisplayJobs;

/**
 * Main Plugin Class
 */
class Plugin
{

    /**
     * Constructor
     */
    private $plugin_file;

    /**
     * Constructor for the Plugin class.
     *
     * @param string|null $plugin_file The main plugin file path.
     */
    public function __construct($plugin_file = null)
    {
        // Store the main plugin file path
        $this->plugin_file = $plugin_file;
        $this->init();
    }



    private function init()
    {

        // lifecycle
        if ($this->plugin_file) {
            register_activation_hook($this->plugin_file, [$this, 'activate']);
            register_deactivation_hook($this->plugin_file, [$this, 'deactivate']);
        }

        // admin UI + settings
        add_action('admin_menu', [$this, 'admin_menu']);
        add_action('admin_init', [$this, 'admin_init']);
        add_action('wp_enqueue_scripts', [$this, 'public_enqueue_scripts']);

        // frontend
        add_action('admin_enqueue_scripts', [$this, 'admin_enqueue_scripts']);
        add_shortcode('display_jobs', [$this, 'display_jobs_shortcode']);
    }

    public function activate()
    {
        Activate::activate();
    }

    public function deactivate()
    {
        Deactivate::deactivate();
    }

    public function admin_init()
    {
        RegisterMenu::hjm_admin_init();
    }

    public function admin_menu()
    {
        Menu::hjm_add_settings_page();
    }

    public function admin_enqueue_scripts()
    {
        EnqueueFiles::admin_enqueue_scripts();
    }

    /**
     * Enqueue public-facing scripts and styles.
     */
    public function public_enqueue_scripts()
    {
        EnqueueFiles::public_enqueue_scripts();
    }


    public function display_jobs_shortcode()
    {
        return DisplayJobs::display_jobs_shortcode();
    }
}
