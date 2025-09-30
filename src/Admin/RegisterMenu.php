<?php

namespace Hirez\JobManager\Admin;

class RegisterMenu
{
    public static function hjm_admin_init()
    {
        // Hook into admin_init to register our settings
        register_setting('save_hjm_settings', 'hjm_api_config');


        add_settings_section(
            'hirez_config_section',
            __('Hirez API Configuration', 'wordpress'),
            [__CLASS__, 'hirez_config_settings_section_callback'],
            'save_hjm_settings'
        );

        add_settings_field(
            'hirez_xml_url',
            __('Add XML URL', 'wordpress'),
            array(__CLASS__, 'hirez_legal_xml_url_render'),
            'save_hjm_settings',
            'hirez_config_section'
        );

        add_settings_field(
            'hirez_api_username',
            __('Add API username', 'wordpress'),
            array(__CLASS__, 'hirez_legal_api_username_render'),
            'save_hjm_settings',
            'hirez_config_section'
        );

        add_settings_field(
            'hirez_state_data',
            __('Add a State', 'wordpress'),
            array(__CLASS__, 'hirez_state_render'),
            'save_hjm_settings',
            'hirez_config_section'
        );
        add_settings_field(
            'hirez_state_visible',
            __('Make State Visible', 'wordpress'),
            array(__CLASS__, 'hirez_state_visible_render'),
            'save_hjm_settings',
            'hirez_config_section'
        );
        add_settings_field(
            'hirez_job_list_header',
            __('Job List header', 'wordpress'),
            array(__CLASS__, 'hirez_job_list_header_render'),
            'save_hjm_settings',
            'hirez_config_section'
        );
        add_settings_field(
            'hirez_job_list_url',
            __('Job List URL', 'wordpress'),
            array(__CLASS__, 'hirez_job_list_url_render'),
            'save_hjm_settings',
            'hirez_config_section'
        );
    }

    public static function hirez_config_settings_section_callback()
    {
        echo __('Hirez API Configuration for job listing page', 'wordpress');
    }

    public static function hirez_legal_xml_url_render()
    {
        $options = get_option('hjm_api_config');

        $option_val = (!$options || !array_key_exists('xml_url', $options)) ? '' : $options['xml_url'];

?>
        <input type="text" name="hjm_api_config[xml_url]" value="<?php echo esc_attr($option_val); ?>" id="hjm_xml_url" required>

    <?php
    }
    public static function hirez_legal_api_username_render()
    {
        $options = get_option('hjm_api_config');

        $option_val = (!$options || !array_key_exists('api_username', $options)) ? '' : $options['api_username'];

    ?>
        <input type="text" name="hjm_api_config[api_username]" value="<?php echo esc_attr($option_val); ?>" id="hjm_api_username" required>

    <?php
    }
    public static function hirez_state_render()
    {
        $options = get_option('hjm_api_config');

        $option_val = (!$options || !array_key_exists('state', $options)) ? '' : $options['state'];

    ?>
        <input type="text" name="hjm_api_config[state]" value="<?php echo esc_attr($option_val); ?>" id="hjm_state" required>

    <?php
    }

    public static function hirez_state_visible_render()
    {
        $options = get_option('hjm_api_config');
        $option_val = (!$options || !array_key_exists('state_visible', $options)) ? '' : $options['state_visible'];
    ?>
        <input type="checkbox" name="hjm_api_config[state_visible]" value="yes" id="hjm_state_visible" <?php echo $option_val ? 'checked' : ''; ?>>
    <?php
    }


    public static function hirez_job_list_header_render()
    {
        $options = get_option('hjm_api_config');
        $option_val = (!$options || !array_key_exists('job_list_header', $options)) ? '' : $options['job_list_header'];
    ?>
        <textarea name="hjm_api_config[job_list_header]" id="hjm_job_list_header" value="<?php echo esc_attr($option_val); ?>"><?php echo esc_attr($option_val); ?></textarea>
    <?php
    }

    public static function hirez_job_list_url_render()
    {
        $options = get_option('hjm_api_config');

        $option_val = (!$options || !array_key_exists('job_list_url', $options)) ? '' : $options['job_list_url'];

    ?>
        <input type="text" name="hjm_api_config[job_list_url]" value="<?php echo esc_attr($option_val); ?>" id="hjm_state" required>

<?php
    }
}
