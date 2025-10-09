<?php


namespace Hirez\JobManager\CallBack;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Class WPStarter
 * @package Hirez\JobManager
 */
class WPStarter
{

    public static function add_job_post()
    {
        $api_config = get_option('hjm_api_config', '');
        $feed_url = $api_config['xml_url'] ?? '';
        $get_state = preg_split('/,\s*/', $api_config['state']);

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

        $job_list = (array)$xml->jobs;

        $existing_jobs = get_posts(array(
            'numberposts' => -1,
            'post_type' => 'job',
            'fields' => 'ids'
        ));

        // Get value for the meta key 'job_id'
        if (sizeof($existing_jobs) > 0) {
            $existing_jobs_IDs = array_map([__CLASS__, "is_unique_meta"], $existing_jobs);

            $available_xml_jobs = array_map([__CLASS__, 'is_unique_id'], $job_list);

            $non_existing_jobs = array_diff($existing_jobs_IDs, $available_xml_jobs);


            // Remove the job posts which IDs doesnt match with available jobs of the API.
            array_map([__CLASS__, 'remove_post'], $non_existing_jobs);


            foreach ($job_list as $job) {
                $title = esc_html((string) $job->job_attributes->title);
                $desc  = wp_kses_post((string) $job->job_attributes->description);
                $url   = esc_url((string) $job->job_attributes->job_url);
                $reference_id = esc_html((string) $job->job_attributes->reference_id);

                // Filter the posts by the meta key 'job_id'
                $existing_post_id = get_posts(array(
                    'post_type' => 'job',
                    'meta_key' => 'job_id',
                    'meta_value' => $reference_id,
                    'fields' => 'ids'
                ));

                if (!empty($existing_post_id)) {
                    continue;
                }
                // if (!in_array($job['newton:state'], $get_state)) {
                //     continue;
                // }

                $post_data = array(
                    'post_title'   => $title,
                    'post_content' => $desc,
                    'post_status'  => 'publish',
                    'post_type'    => 'job',
                );

                // Insert the post into the database
                $post_id = wp_insert_post($post_data);

                if (!is_wp_error($post_id)) {
                    update_post_meta($post_id, 'job_id', $reference_id);
                }
            }
        }
    }

    public static function is_unique_id($record)
    {
        return $record['reference_id'];
    }

    public static function is_unique_meta($id)
    {

        return get_post_meta($id, 'job_id')[0];
    }

    // Delete the posts that are not available on the API
    public static function remove_post($job_id)
    {

        $remove_Ids = get_posts(array(
            'post_type' => 'job',
            'meta_key' => 'job_id',
            'meta_value' => $job_id,
            'fields' => 'ids'
        ));


        wp_delete_post($remove_Ids[0], true);
    }
}
