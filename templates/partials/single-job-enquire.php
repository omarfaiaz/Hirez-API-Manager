<?php

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

use Hirez\JobManager\CallBack\ShortCode\FormFields;

$form_controller = new FormFields();

$post_meta = get_post_meta(get_the_ID());

$reference_id = $post_meta['job_id'][0];

$api_config = get_option('hjm_api_config', '');
$base_url = 'https://openapi.hiretual.com';
$api_username = $api_config['api_username'] ?? '';
$api_url = $base_url . '/v1/posts/' . $reference_id . '/application-form';
$form_fields = $form_controller->fetch_data($api_url, $api_username);
$output = '';
if (is_wp_error($form_fields)) {
    error_log('HJM API error: ' . $form_fields->get_error_message());
    $output .= '<div class="notice notice-error"><p>' . esc_html($form_fields->get_error_message()) . '</p></div>';
} else {
    // Capture the form output using ob_start
    ob_start();
    $form_controller->render_dynamic_form($form_fields);
    $form_html = ob_get_clean();
    $output .= $form_html;
}


echo $output;
