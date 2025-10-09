<?php

$show_enquiry = get_query_var('enquire', null) !== null; // endpoint present?





get_header();
$api_config = get_option('pjl_api_config');



?>
<div class="wrap">
    <div id="primary" class="content-area">
        <main id="main" class="site-main" role="main">
            <?php
            if ($show_enquiry) {
                get_template_part('partials/single-job', 'enquire');
            } else {
                // Normal single template
                get_template_part('partials/single-job', 'default');
            }
            // Always load plugin partials (do not rely on theme)
            $part_file = __DIR__ . '/partials/single-job-' . ($show_enquiry ? 'enquire' : 'default') . '.php';
            if (file_exists($part_file)) {
                include $part_file;
            } else {
                // fallback to theme if plugin partial missing
                get_template_part('partials/single-job', $show_enquiry ? 'enquire' : 'default');
            }
            ?>

        </main><!-- #main -->
    </div><!-- #primary -->
</div>
<?php
get_footer();
?>