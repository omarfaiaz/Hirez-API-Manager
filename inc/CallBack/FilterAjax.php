<?php


namespace Hirez\JobManager\CallBack;

if (!defined('ABSPATH')) {
    exit;
}


/**
 * Class FilterAjax
 * @package Hirez\JobManager
 */


class FilterAjax
{

    public static function hjm_filter_ajax()
    {
        $paged = isset($_POST['page']) ? intval($_POST['page']) : 1;

        $args = array(
            'post_type' => 'job',
            'posts_per_page' => 12,
            'orderby' => 'date',
            'order' => 'DESC',
            'paged' => $paged,
        );

        $meta_query = array(
            'relation' => 'AND'
        );

        if (isset($_POST['state']) && !empty($_POST['state']) && ($_POST['state'] != 'all-states')) {
            $meta_query[] = array(
                'key' => 'state',
                'value' => $_POST['state'],
                'compare' => '='
            );
        }

        if (isset($_POST['city']) && !empty($_POST['city']) && ($_POST['city'] != 'all-cities')) {
            $meta_query[] = array(
                'key' => 'city',
                'value' => $_POST['city'],
                'compare' => '='
            );
        }

        if (isset($_POST['department']) && !empty($_POST['department']) && ($_POST['department'] != 'all-departments')) {
            $meta_query[] = array(
                'key' => 'department',
                'value' => $_POST['department'],
                'compare' => '='
            );
        }

        if (isset($_POST['remoteStatus']) && !empty($_POST['remoteStatus']) && ($_POST['remoteStatus'] != 'filter-remoteStatus')) {
            $meta_query[] = array(
                'key' => 'remoteStatus',
                'value' => $_POST['remoteStatus'],
                'compare' => '='
            );
        }

        if (count($meta_query) > 1) {
            $args['meta_query'] = $meta_query;
        }

        if (isset($_POST['search_term']) && !empty($_POST['search_term'])) {
            $args['s'] = sanitize_text_field($_POST['search_term']);
        }

        $posts = new \WP_Query($args);

        $total_matched_posts = $posts->found_posts;


        ob_start();

        if ($posts->have_posts()) {
            while ($posts->have_posts()) {
                $posts->the_post();
                include(JOB_MANAGER_PATH . '/templates/job-list_temp.php');
            }
        }

        $posts_html = ob_get_clean();

        // Output the updated pagination links
        $pagination = paginate_links(array(
            'total' => $posts->max_num_pages,
            'current' => $paged,
            'format' => '?paged=%#%',
            'prev_text' => __('&#10094;', 'paycor-job-list'),
            'next_text' => __('&#10095;', 'paycor-job-list'),
            'type' => 'array'
        ));

        $pagination_html = '';
        if ($pagination) {
            $pagination_html =  implode(' ', $pagination);
        }

        wp_send_json_success(array(
            'posts' => $posts_html,
            'pagination' => $pagination_html,
            'total_matched_posts' => $total_matched_posts,
        ));

        wp_die();
    }

    // Get cities after changing the STATE input
    public static function plj_get_cities()
    {
        $cities = unserialize(get_option('cities_by_state'));

        $cities = array_map(function ($cities) {
            sort($cities);
            return $cities;
        }, $cities);

        $state = $_POST['state'];

        echo '<span class="custom-option selected" data-value="all-cities">All Cities</span>';

        foreach ($cities[$state] as $value) {
            echo '<span class="custom-option" data-value="' . esc_attr($value) . '">' . esc_html($value) . '</span>';
        }

        wp_die(); // <- THIS STOPS EXECUTION AND PREVENTS '0'
    }
}
