 <article class="job-container" style="padding: 40px 0;">

     <div class="job-content">
         <a href="<?php echo (isset($api_config['job_list_url']) && $api_config['job_list_url']) ? $api_config['job_list_url'] : ''; ?>">Go back to the job list</a>

         <div class="apply-job-btn">
             <a href="<?php echo get_the_permalink(); ?>/enquire">Apply Now</a>
         </div>

         <article class="job type-job">

             <div class="entry-content" style="padding: 20px 0">
                 <h1 class="single-job_title"> <?php echo get_the_title(); ?></h1>

                 <?php
                    $text_content = strip_tags(get_the_content(), '<strong><ul><li>');

                    $text_content = preg_replace('/<br\s*\/?>/i', "\n", $text_content);

                    $text_content = str_replace('&nbsp;', ' ', $text_content);

                    $text_content = preg_replace("/(\r\n|\n|\r)+/", "\n", $text_content);
                    $text_content = preg_replace('/\s*style=("|\').*?("|\')/i', '', $text_content);
                    echo nl2br($text_content);
                    ?>
             </div>

         </article>

     </div><!--/.job-content-->

     <div class="apply-job-btn">
         <a href="<?php echo get_the_permalink(); ?>/enquire">Apply Now</a>
     </div>

 </article><!--/.job-container-->