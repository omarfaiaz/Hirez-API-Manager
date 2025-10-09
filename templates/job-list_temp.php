<?php

$department = get_post_meta(get_the_ID(), 'department', true);
$state      = get_post_meta(get_the_ID(), 'state', true);
$city       = get_post_meta(get_the_ID(), 'city', true);
?>
<li class="job-box">
    <div class="job-title-box">
        <h3 class="job-location">
            <a href="<?php echo esc_url( get_the_permalink() ); ?>"><?php the_title(); ?></a>
        </h3>
        <div class="job-designation-box">
            <img src="<?php echo esc_url( JOB_MANAGER_URL . 'assets/icons/' . ( $department ? $department : 'default' ) . '.svg' ); ?>" alt="" />
            <span><?php echo esc_html( $department ); ?></span>
        </div>
    </div>
     <?php if ( ! empty( $state ) && ! empty( $city ) ) : ?>
    <div class="job-location-box">
        <img src="<?php echo esc_url( JOB_MANAGER_URL . 'assets/icons/location.svg' ); ?>" alt="Job Location" class="location-icon" />
            <span><?php echo esc_html( $state ) . ', ' . esc_html( $city ); ?></span>
    </div>
     <?php endif; ?>
</li>
<?php