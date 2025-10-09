<?php


namespace Hirez\JobManager\Base;

use Hirez\JobManager\Base\Activate;
use Hirez\JobManager\Base\Deactivate;
use Hirez\JobManager\CallBack\EnqueueFiles;
use Hirez\JobManager\Admin\Menu;
use Hirez\JobManager\Admin\RegisterMenu;
use Hirez\JobManager\CallBack\ShortCode\DisplayJobs;
use Hirez\JobManager\CallBack\WPStarter;
use Hirez\JobManager\CallBack\JobFromHandeller;
use Hirez\JobManager\CallBack\FilterAjax;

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


        add_action('wp', [$this, 'wp']);
        add_action('hjm_scheduling_event', [$this, 'hjm_scheduling_event']);
        // add_action('init', [$this, 'hjm_scheduling_event']);
        add_action('wp_ajax_nopriv_submit_job_application', [$this, 'submit_job_application']);
        add_action('wp_ajax_submit_job_application', [$this, 'submit_job_application']);
        // admin UI + settings
        add_action('admin_menu', [$this, 'admin_menu']);
        add_action('admin_init', [$this, 'admin_init']);
        add_action('wp_enqueue_scripts', [$this, 'public_enqueue_scripts']);

        // frontend
        add_action('admin_enqueue_scripts', [$this, 'admin_enqueue_scripts']);
        add_shortcode('display_jobs', [$this, 'display_jobs_shortcode']);

        add_action('wp_ajax_filter_posts', [$this, 'filter_posts']);
        add_action('wp_ajax_nopriv_filter_posts', [$this, 'filter_posts']);


        add_action('init', function () {
            add_rewrite_endpoint('enquire', EP_PERMALINK);
        });


        add_filter('query_vars', function ($vars) {
            $vars[] = 'enquire';
            return $vars;
        });

        add_filter('single_template', [$this, 'load_job_template']);
    }

    public function load_job_template($template)
    {
        global $post;

        // only proceed for job CPT
        if (! isset($post) || 'job' !== $post->post_type) {
            return $template;
        }

        // plugin root (two levels up from src/Base)
        $plugin_root = dirname(__DIR__, 2);
        $plugin_template = $plugin_root . '/templates/single-job.php';

        if (file_exists($plugin_template)) {
            // Force plugin template even if theme provides one
            return $plugin_template;
        }

        return $template;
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

    public function wp()
    {
        if (!wp_next_scheduled('hjm_scheduling_event')) {
            wp_schedule_event(time(), 'hourly', 'hjm_scheduling_event');
        }
    }

    public function hjm_scheduling_event()
    {
        WPStarter::add_job_post();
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

    public function filter_posts()
    {
        FilterAjax::hjm_filter_ajax();
    }


    public function get_cities()
    {
        FilterAjax::plj_get_cities();
    }

    public function submit_job_application()
    {
        return JobFromHandeller::submit_job_application();
    }
}
