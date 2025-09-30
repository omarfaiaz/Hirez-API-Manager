<?php


namespace Hirez\JobManager\CallBack\ShortCode;

if (!defined('ABSPATH')) {
    exit;
}

use Hirez\JobManager\CallBack\ShortCode\FormFields;

class DisplayJobs extends FormFields
{
    public static function display_jobs_shortcode()
    {
        $api_config = get_option('hjm_api_config', '');
        $feed_url = $api_config['xml_url'] ?? '';

        if (empty($feed_url)) {
            return '<p>No job feed URL configured.</p>';
        }

        // Get the XML data
        $response = wp_remote_get($feed_url, array('timeout' => 20));

        if (is_wp_error($response)) {
            return '<p>Unable to retrieve job feed.</p>';
        }

        $body = wp_remote_retrieve_body($response);
        if (empty($body)) {
            return '<p>No job feed data found.</p>';
        }

        // Parse XML
        $xml = simplexml_load_string($body, 'SimpleXMLElement', LIBXML_NOCDATA);
        if (!$xml || !isset($xml->jobs->job)) {
            return '<p>Invalid XML structure.</p>';
        }

        $base_url = 'https://openapi.hiretual.com';
        $api_username = $api_config['api_username'] ?? '';

        $output = '<div class="job-feed">';
        
        foreach ($xml->jobs->job as $job) {
            $title = esc_html((string) $job->job_attributes->title);
            $desc  = wp_kses_post((string) $job->job_attributes->description);
            $url   = esc_url((string) $job->job_attributes->job_url);
            $reference_id = esc_html((string) $job->job_attributes->reference_id);

            // Start job item
            $output .= '<div class="job-item" style="margin-bottom:30px;">';
            $output .= "<h3><a href='{$url}' target='_blank' rel='noopener'>{$title}</a></h3>";
            $output .= "<div class='job-desc'>{$desc}</div>";

            // Get form data
            $api_url = $base_url . '/v1/posts/' . $reference_id . '/application-form';
            $form_fields = self::fetch_data($api_url, $api_username);

            if (is_wp_error($form_fields)) {
                error_log('HJM API error: ' . $form_fields->get_error_message());
                $output .= '<div class="notice notice-error"><p>' . esc_html($form_fields->get_error_message()) . '</p></div>';
            } else {
                // Capture the form output using ob_start
                ob_start();
                self::render_dynamic_form($form_fields);
                $form_html = ob_get_clean();
                $output .= $form_html;
            }
            
            $output .= '</div>'; // Close job-item
        }
        
        $output .= '</div>'; // Close job-feed

        return $output;
    }
}