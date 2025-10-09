<?php


namespace Hirez\JobManager\CallBack\ShortCode;

if (!defined('ABSPATH')) {
    exit;
}

use Hirez\JobManager\CallBack\ShortCode\FormFields;

class DisplayJobs extends FormFields

{

    public static function all_meta($id)
    {
        return
            [
                'state' => get_post_meta($id, 'state')[0] ?? [],
                'city' => get_post_meta($id, 'city')[0] ?? [],
                'department' => get_post_meta($id, 'department')[0] ?? [],
                'remoteStatus' => get_post_meta($id, 'remoteStatus')[0] ?? [],
            ];
    }

    public static function display_jobs_shortcode()
    {
        $all_ids = get_posts([
            'numberposts' => -1,
            'post_type' => 'job',
            'fields' => 'ids'
        ]);

        $api_config = get_option('hjm_api_config', '');

        $meta_values = array_map([__CLASS__, 'all_meta'], $all_ids);


        $new_array = array();

        $new_array = array_reduce($meta_values, function ($carry, $item) {

            foreach ($item as $key => $value) {

                $carry[$key][] = $value;
            }
            return $carry;
        }, array());

        $new_array = array_map('array_unique', $new_array);



        $meta_query = array(
            'relation' => 'AND'
        );


        if (isset($_GET['state']) && !empty($_GET['state']) && ($_GET['state'] != 'all-states')) {
            $meta_query[] = array(
                'key' => 'state',
                'value' => $_GET['state'],
                'compare' => '='
            );
        }


        if (isset($_GET['department']) && !empty($_GET['department']) && $_GET['department'] !== 'all-departments') {
            $department = sanitize_text_field($_GET['department']);
            $meta_query[] = [
                'key'     => 'department',
                'value'   => $department
            ];
        }


        $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
        $args = array(
            'post_type' => 'job',
            'posts_per_page' => 12,
            'orderby' => 'date',
            'order' => 'DESC',
            'paged' => $paged,
        );

        if (count($meta_query) > 1) {
            $args['meta_query'] = $meta_query;
        }

        $query = new \WP_Query($args);


?>
        <style>
            #primary {
                max-width: 1200px;
            }

            .wrap {
                background: #fff;
            }
        </style>
        <div class="job-list_block">
            <div class="job-list_header">

                 <?php if (isset($api_config['job_list_header']) && $api_config['job_list_header']) : ?>
                    <h2><?php echo $api_config['job_list_header']; ?></h2>
                <?php endif; ?>

                <?php

                include_once(JOB_MANAGER_PATH . '/templates/filter_temp.php'); 

                ?>
                <div class="job-list_items">
                    <div class="loader-wrapper">
                        <div class="plj-filter_loader"></div>
                    </div>


                    <div class="job-number__container">
                        <span><?php echo  $query->found_posts; ?> Opportunites</span>
                    </div>
                    <div id="job-post">

                        <ul class="all-job">

                            <?php

                            if ($query->have_posts()) :
                                while ($query->have_posts()) :
                                    $query->the_post();

                                    include(JOB_MANAGER_PATH . '/templates/job-list_temp.php');
                            ?>


                                <?php
                                endwhile;

                                ?>
                        </ul>
                    </div>


                    <div id="pagination">
                        <?php
                                $pagination = paginate_links(array(
                                    'total' => $query->max_num_pages,
                                    'current' => $paged,
                                    'format' => '?paged=%#%',
                                    'prev_text' => __('&#10094;', 'paycor-job-list'),
                                    'next_text' => __('&#10095;', 'paycor-job-list'),
                                    'type' => 'array'
                                ));

                                if ($pagination) {
                                    echo implode(' ', $pagination);
                                }
                        ?>
                    </div>
                <?php

                                wp_reset_postdata();
                            endif;
                ?>
                </div>
            </div>
        </div>


<?php
    }
}
