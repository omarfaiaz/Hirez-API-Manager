<?php

$options            = get_option('pjl_api_config');
$state_visible      = (!$options || !array_key_exists('state_visible', $options)) ? '' : $options['state_visible'];
$all_states         = $options['state'];
$all_cities         = $new_array['city'];

$total_states       = sizeof($new_array['state']);

$redirected_state   = isset($_GET['state']) ? sanitize_text_field($_GET['state']) : '';
$redirected_roles   = isset($_GET['department']) ? sanitize_text_field($_GET['department']) : '';



?>


<div class="job-list_filters">
    <div id="search-bar" class="plj-filter_field search-bar">

        <div class="search-bar-container">

            <div class="search-container">
                <div class="search-icon">

                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.4998 17.5003L13.7615 13.7553M15.8332 8.75033C15.8332 10.6289 15.0869 12.4306 13.7585 13.759C12.4301 15.0874 10.6285 15.8337 8.74984 15.8337C6.87122 15.8337 5.06955 15.0874 3.74116 13.759C2.41278 12.4306 1.6665 10.6289 1.6665 8.75033C1.6665 6.87171 2.41278 5.07004 3.74116 3.74165C5.06955 2.41327 6.87122 1.66699 8.74984 1.66699C10.6285 1.66699 12.4301 2.41327 13.7585 3.74165C15.0869 5.07004 15.8332 6.87171 15.8332 8.75033Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
                <input
                    type="text"
                    class="search-bar"
                    name="search_term" id="filter-search-term"
                    placeholder="Search for Job title or Job description"
                    aria-label="Search for jobs">

                <div id="close-search" class="close-search">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <line x1="18" y1="6" x2="6" y2="18" stroke="black" stroke-width="2" stroke-linecap="round" />
                        <line x1="6" y1="6" x2="18" y2="18" stroke="black" stroke-width="2" stroke-linecap="round" />
                    </svg>

                </div>
            </div>

            <?php

            if ($state_visible) : ?>
                <div class="plj-filter_field states">
                    <div class="custom-select-wrapper">
                        <div class="custom-select-trigger">All States</div>
                        <div class="custom-options">
                            <span class="custom-option selected" data-value="all-states">All States</span>
                            <?php
                            foreach ($new_array['state'] as $value) :
                                if (!empty($value)) :
                            ?>
                                    <span class="custom-option" data-value="<?php echo esc_attr($value); ?>"><?php echo esc_attr($value); ?></span>
                            <?php
                                endif;
                            endforeach;
                            ?>
                        </div>
                    </div>
                    <input type="hidden" name="state" id="filter-state" value="all-departments">
                </div>
            <?php
            endif;
            ?>



            <div class="plj-filter_field cities">
                <div class="custom-select-wrapper">
                    <div class="custom-select-trigger">All Cities</div>
                    <div class="custom-options">
                        <span class="custom-option selected" data-value="all-cities">All Cities</span>

                        <?php
                        if ($state_visible && $redirected_state) :
                            $cities = unserialize(get_option('cities_by_state'));

                            $cities = array_map(function ($cities) {
                                sort($cities);
                                return $cities;
                            }, $cities);

                            $state = strtoupper($redirected_state);

                            foreach ($cities[$state] as $value) : ?>
                                <span class="custom-option" data-value="<?php echo esc_attr($value); ?>"><?php echo esc_attr($value); ?></span>
                                <?php
                            endforeach;
                        else:
                            asort($all_cities);
                            foreach ($all_cities as $value) :
                                if (!empty($value)) :
                                ?>
                                    <span class="custom-option" data-value="<?php echo esc_attr($value); ?>"><?php echo esc_attr($value); ?></span>
                        <?php
                                endif;
                            endforeach;
                        endif;
                        ?>
                    </div>

                </div>

                <input type="hidden" name="city" id="filter-city" value="all-cities">
            </div>


            <div class="plj-filter_field departments">
                <div class="custom-select-wrapper">
                    <div class="custom-select-trigger">All Departments</div>
                    <div class="custom-options">
                        <span class="custom-option selected" data-value="all-departments">All Departments</span>
                        <?php
                        foreach ($new_array['department'] as $value) :
                            if (!empty($value)) :
                        ?>
                                <span class="custom-option" data-value="<?php echo esc_attr($value); ?>"><?php echo esc_attr($value); ?></span>
                        <?php
                            endif;
                        endforeach;
                        ?>
                    </div>
                </div>
                <input type="hidden" name="department" id="filter-department" value="all-departments">


            </div>

            <div class="plj-filter_field status">

                <div class="custom-select-wrapper">
                    <div class="custom-select-trigger">All Statuses</div>
                    <div class="custom-options">
                        <span class="custom-option selected" data-value="filter-remoteStatus">All Statuses</span>
                        <?php
                        foreach ($new_array['remoteStatus'] as $value) :
                            if (!empty($value)) :
                        ?>
                                <span class="custom-option" data-value="<?php echo esc_attr($value); ?>"><?php echo esc_attr($value); ?></span>
                        <?php
                            endif;
                        endforeach;
                        ?>
                    </div>
                </div>
                <input type="hidden" name="remoteStatus" id="filter-remoteStatus" value="filter-remoteStatus">
            </div>


            <button id="filter-button">Apply Filter</button>
        </div>
    </div>

    <!-- Mobile Filter -->
    <div id="mobile-header" class="container mobile-header">
        <div class="mobile-searchBar">
            <div class="search-container">
                <div class="search-icon">

                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.4998 17.5003L13.7615 13.7553M15.8332 8.75033C15.8332 10.6289 15.0869 12.4306 13.7585 13.759C12.4301 15.0874 10.6285 15.8337 8.74984 15.8337C6.87122 15.8337 5.06955 15.0874 3.74116 13.759C2.41278 12.4306 1.6665 10.6289 1.6665 8.75033C1.6665 6.87171 2.41278 5.07004 3.74116 3.74165C5.06955 2.41327 6.87122 1.66699 8.74984 1.66699C10.6285 1.66699 12.4301 2.41327 13.7585 3.74165C15.0869 5.07004 15.8332 6.87171 15.8332 8.75033Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
                <input
                    type="text"
                    class="search-bar"
                    name="search_term" id="mymobileinput"
                    placeholder="Search for Job title or Job description"
                    aria-label="Search for jobs">

                <div id="mobile-close-search" class="close-search">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <line x1="18" y1="6" x2="6" y2="18" stroke="black" stroke-width="2" stroke-linecap="round" />
                        <line x1="6" y1="6" x2="18" y2="18" stroke="black" stroke-width="2" stroke-linecap="round" />
                    </svg>
                </div>
            </div>


            <div class="plj-mobile-filter-nav">
                <img id="filter" src="<?php echo JOB_MANAGER_URL . 'assets/icons/mobile-filter.svg'; ?>" alt="" />
                <div class="plj-filter-count">0</div>
            </div>

        </div>

        <div id="mobileHeader" class="mobileHeader-popup">
            <div class="head">
                <h2>Filters</h2>
                <div id="crossbtn">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <line x1="18" y1="6" x2="6" y2="18" stroke="black" stroke-width="2" stroke-linecap="round" />
                        <line x1="6" y1="6" x2="18" y2="18" stroke="black" stroke-width="2" stroke-linecap="round" />
                    </svg>
                </div>

            </div>

            <div class="popup-search-section">
                <div class="mobilestates">
                    <h2>States:</h2>
                    <div class="state-list">
                        <ul class="mylist" id="filter-mobile-state">

                            <li class="selected">All States</li>
                            <?php foreach ($new_array['state'] as $value) :
                                if (!empty($value)) :
                            ?>
                                    <li value="<?php echo esc_attr($value); ?>"><?php echo esc_attr($value); ?></li>
                            <?php
                                endif;
                            endforeach;
                            ?>
                        </ul>
                    </div>
                </div>

                <div class="mobilestates">
                    <div class="cities">
                        <h1>Cities:</h1>
                        <div class="custom-select-wrapper">
                            <div class="custom-select-trigger">All Cities</div>
                            <div class="custom-options">
                                <span class="custom-option selected" data-value="all-cities">All Cities</span>

                                <?php
                                if ($state_visible && $redirected_state) :
                                    $cities = unserialize(get_option('cities_by_state'));

                                    $cities = array_map(function ($cities) {
                                        sort($cities);
                                        return $cities;
                                    }, $cities);

                                    $state = strtoupper($redirected_state);

                                    foreach ($cities[$state] as $value) : ?>
                                        <span class="custom-option" data-value="<?php echo esc_attr($value); ?>"><?php echo esc_attr($value); ?></span>
                                        <?php
                                    endforeach;
                                else:
                                    asort($all_cities);
                                    foreach ($all_cities as $value) :
                                        if (!empty($value)) :
                                        ?>
                                            <span class="custom-option" data-value="<?php echo esc_attr($value); ?>"><?php echo esc_attr($value); ?></span>
                                <?php
                                        endif;
                                    endforeach;
                                endif;
                                ?>
                            </div>

                        </div>

                        <input type="hidden" name="department" id="filter-mobile-city" value="all-cities">
                    </div>
                </div>

                <div class="mobilestates">
                    <h2>Departments:</h2>
                    <div class="departments-list">
                        <ul class="mylist1" id="filter-mobile-department">
                            <li value="all-departments">All Departments</li>
                            <?php
                            foreach ($new_array['department'] as $value) :
                                if (!empty($value)) :
                            ?>
                                    <li value="<?php echo esc_attr($value); ?>" <?php echo $redirected_roles === $value ? 'selected' : ''; ?>><?php echo esc_attr($value) ?></li>
                            <?php
                                endif;
                            endforeach;
                            ?>
                        </ul>
                    </div>
                </div>

                <div class="mobilestates">
                    <h2>Status:</h2>
                    <div class="status-list">
                        <ul class="mylist2" id="filter-mobile-remoteStatus">
                            <li value="filter-remoteStatus">All Statuses</li>
                            <?php
                            foreach ($new_array['remoteStatus'] as $value) :
                                if (!empty($value)) :
                            ?>
                                    <li value="<?php echo esc_attr($value); ?>"><?php echo $value ?></li>
                            <?php
                                endif;
                            endforeach;
                            ?>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="buttonbox">
                <button id="mobile-filter-button">Apply Filter</button>
            </div>
        </div>
        </section>
    </div>
</div>