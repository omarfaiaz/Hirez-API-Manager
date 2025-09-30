<?php

namespace Hirez\JobManager\Admin;

class Menu
{
    // Hook into the admin menu to add the settings page
    public static function hjm_add_settings_page()
    {
        add_submenu_page(
            'tools.php',
            'Hirez Job Manager',
            'Hirez Job Manager',
            'manage_options',
            'hjm-settings',
            array(__CLASS__, 'render_settings_page')
        );
    }

    // Add a function to generate the settings page
    public static function render_settings_page()
    {
?>
        <div class="wrap">
            <h2>Hirez Job Manager</h2>

            <form method="post" action="options.php">
                <?php

                settings_fields('save_hjm_settings');
                do_settings_sections('save_hjm_settings');

                submit_button();

                ?>

                <div class="refresh-job-list_btn">
                    <button id="refresh-button" type="button" class="button button-secondary">Refresh</button>
                    <div class="refresh-loader"></div>
                </div>

            </form>
        </div>
<?php
    }
}
