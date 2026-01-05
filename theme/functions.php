<?php
/*Theme start*/
	function child_style_enqueue() {
		wp_enqueue_style( "child_style", get_stylesheet_uri(), [], filemtime( get_stylesheet_directory() . '/style.css' ) );
		if(is_singular("service") && get_post_meta( get_the_ID(),  "have_related_post", true)){
			wp_enqueue_style( "service_slider_style", get_stylesheet_directory_uri() . '/service-slider-style.css', [], filemtime( get_stylesheet_directory() . '/service-slider-style.css' ) );
		}
	}

	add_action( "wp_enqueue_scripts", "child_style_enqueue" );



/*Theme start End*/


// Previous month and year

function previous_month_year_shortcode() {
    $current_month = date('n'); // Get current month as a number (1-12)
    $current_year = date('Y'); // Get current year
    
    $previous_month = $current_month - 1; // Calculate previous month
    
    // Handle December to January transition
    if ($previous_month < 1) {
        $previous_month = 12; // Set to December
        $current_year--; // Decrement the year
    }
    
    // Get the month name
    $month_name = date('F', mktime(0, 0, 0, $previous_month, 1)); // Return month name
    
    return $month_name . ' ' . $current_year . ' COHORTS'; // Return month, year, and "COHORTS"
}
add_shortcode('previous_month_year', 'previous_month_year_shortcode');


// Previous month and year
function post_video_fild(){
    $custom_field_value = get_post_meta(get_the_ID(), 'video_recording', true);
    if (!empty($custom_field_value)) {
        return $custom_field_value;
    }
}

add_shortcode( 'post_video_fild', 'post_video_fild' );

// Video Show

function get_hide_ides(){
    $args = array(
        'post_type' => 'instructors',
        'posts_per_page' => -1
    );
    $instructors_query = new WP_Query($args);

    $post_ids = [];

    if ($instructors_query->have_posts()) {
        while ($instructors_query->have_posts()) {
            $instructors_query->the_post();
            $post_id = get_the_ID();
            if(get_post_meta($post_id, 'hide_this_profile', true)){
                $post_ids[] =  $post_id;
            }
        }
        wp_reset_postdata();
    }
    return $post_ids;
}

$hide_ides;

add_action( "wp_head", function(){
    global $hide_ides;
    $hide_ides = get_hide_ides();
});

add_action('elementor/query/instructors_query_ip', function ($query) {
    global $hide_ides;
    $query->set('post__not_in', $hide_ides);
});


function order_number(){
    $output;
    $post_id = get_the_ID();
    if(get_post_meta($post_id, 'display_order', true)){
        $output = get_post_meta($post_id, 'display_order', true);
    }else{
        $output = "";
    }
    return "order_number|" . $output;
}

add_shortcode( "order_number", "order_number" );


// Filter Review Serial

add_action('elementor/query/review_query', function ($query) {
    $query->set('post_type', 'review');
    $query->set('meta_key', 'display_order');
    $query->set('orderby', 'meta_value_num'); // Order by numeric value of display_order
    $query->set('order', 'ASC'); // Ascending order
});

// Filter Courses Serial


function get_show_course_ids(){
    $args = array(
        'post_type' => 'courses',
        'posts_per_page' => -1
    );
    $courses_query = new WP_Query($args);

    $post_ids = [];

    if ($courses_query->have_posts()) {
        while ($courses_query->have_posts()) {
            $courses_query->the_post();
            $post_id = get_the_ID();
            // Check if 'hide_on_courses_page' is set to false or "Off"
            if (!get_post_meta($post_id, 'hide_on_courses_page', true)) {
                $post_ids[] = $post_id;
            }
        }
        wp_reset_postdata();
    }
    return $post_ids;
}

$show_course_ids;

add_action("wp_head", function(){
    global $show_course_ids;
    $show_course_ids = get_show_course_ids();
});

add_action('elementor/query/show_courser_with_filter', function ($query) {
    global $show_course_ids;
    $query->set('post__in', $show_course_ids);
});



// Add webnear from to the footer
function webnear_from() {
	
	// Elementor Exit intent popup
	if ( is_page( 24862 ) ) {
        echo do_shortcode('[elementor-template id="26211"]');
    }
	
    if ( !is_page( 5467 ) || !is_page( 9112 ) ) {
        echo do_shortcode('[elementor-template id="1897"]');
    }

    if(is_page( 8039 ) || is_page( 14563 )){
        echo do_shortcode('[elementor-template id="8766"]');
        echo '<script>
                {
                    const getDataWebNearShowBtn = document.querySelectorAll(`[href="#data_webinar_form"]`);
                    const getDataWebNearForm = document.querySelector(`.data_en_wb`);
                    const getDataWebNearFormClose = document.querySelector(`.data_web_near_close`);
                    for(let eachWebNearBtn of getDataWebNearShowBtn){
                        eachWebNearBtn.addEventListener(`click`, function(e){
                            e.preventDefault();
                            getDataWebNearForm.setAttribute(`show_status`, true);
                        })
                    }
                    getDataWebNearFormClose.addEventListener(`click`, function(){
                        getDataWebNearForm.setAttribute(`show_status`, false);
                    })
                }
            </script>';
    }
	//Ace mock interview registration
	 if (is_page(26503)) {
        echo do_shortcode('[elementor-template id="26569"]');
        echo '<script>
                {
                    const getDataWebNearShowBtn = document.querySelectorAll(`[href="#data_webinar_form"]`);
                    const getDataWebNearForm = document.querySelector(`.data_en_wb`);
                    const getDataWebNearFormClose = document.querySelector(`.data_pop_web_near_close`);
                    for(let eachWebNearBtn of getDataWebNearShowBtn){
                        eachWebNearBtn.addEventListener(`click`, function(e){
                            e.preventDefault();
                            getDataWebNearForm.setAttribute(`show_status`, true);
                        })
                    }
                    getDataWebNearFormClose.addEventListener(`click`, function(){
                        getDataWebNearForm.setAttribute(`show_status`, false);
                    })
                }
            </script>';
    }
	
    if (is_page(17548)) {
        echo do_shortcode('[elementor-template id="25051"]');
        echo '<script>
                {
                    const getDataWebNearShowBtn = document.querySelectorAll(`[href="#data_webinar_form"]`);
                    const getDataWebNearForm = document.querySelector(`.data_en_wb`);
                    const getDataWebNearFormClose = document.querySelector(`.data_pop_web_near_close`);
                    for(let eachWebNearBtn of getDataWebNearShowBtn){
                        eachWebNearBtn.addEventListener(`click`, function(e){
                            e.preventDefault();
                            getDataWebNearForm.setAttribute(`show_status`, true);
                        })
                    }
                    getDataWebNearFormClose.addEventListener(`click`, function(){
                        getDataWebNearForm.setAttribute(`show_status`, false);
                    })
                }
            </script>';
    }

    if (is_page(24758)) {
        echo do_shortcode('[elementor-template id="25055"]');
        echo '<script>
                {
                    const getDataWebNearShowBtn = document.querySelectorAll(`[href="#data_webinar_form"]`);
                    const getDataWebNearForm = document.querySelector(`.data_en_wb`);
                    const getDataWebNearFormClose = document.querySelector(`.data_pop_web_near_close`);
                    for(let eachWebNearBtn of getDataWebNearShowBtn){
                        eachWebNearBtn.addEventListener(`click`, function(e){
                            e.preventDefault();
                            getDataWebNearForm.setAttribute(`show_status`, true);
                        })
                    }
                    getDataWebNearFormClose.addEventListener(`click`, function(){
                        getDataWebNearForm.setAttribute(`show_status`, false);
                    })
                }
            </script>';
    }
	//course AI for Marketing
	    if (is_page(28428)) {
        echo do_shortcode('[elementor-template id="26993"]');
        echo '<script>
                {
                    const getDataWebNearShowBtn = document.querySelectorAll(`[href="#data_webinar_form"]`);
                    const getDataWebNearForm = document.querySelector(`.data_en_wb`);
                    const getDataWebNearFormClose = document.querySelector(`.data_pop_web_near_close`);
                    for(let eachWebNearBtn of getDataWebNearShowBtn){
                        eachWebNearBtn.addEventListener(`click`, function(e){
                            e.preventDefault();
                            getDataWebNearForm.setAttribute(`show_status`, true);
                        })
                    }
                    getDataWebNearFormClose.addEventListener(`click`, function(){
                        getDataWebNearForm.setAttribute(`show_status`, false);
                    })
                }
            </script>';
    }
	
		$string = $_SERVER['REQUEST_URI'];
		$startsWithEvent = strpos($string, "/event/") === 0;
	
	   if($startsWithEvent){
		   $valid_slugs = [
			"/event/build-your-own-instagram-recording",
			"/event/build-ai-agents-from-scratch-v1",
			"/event/build-ai-agents-from-scratch-v2",
			"/event/launch-personalized-marketing-campaign-with-no-code-ai",
			"/event/build-a-smart-no-code-social-media-workflow-with-ai",
			"/event/launch-personalized-email-marketing-campaign-with-no-code-ai",
			"/event/ai-for-marketing"
    	];
		if ((strpos($string, $valid_slugs[0]) === 0) || (strpos($string, $valid_slugs[1]) === 0) || (strpos($string, $valid_slugs[2]) === 0)) {
			echo do_shortcode('[elementor-template id="23067"]');
		} elseif (strpos($string, $valid_slugs[3]) === 0 || strpos($string, $valid_slugs[4]) === 0 || strpos($string, $valid_slugs[5]) === 0){
			echo do_shortcode('[elementor-template id="26993"]');
		} elseif (strpos($string, $valid_slugs[6]) === 0){
			echo do_shortcode('[elementor-template id="28815"]');
		} else {
			echo do_shortcode('[elementor-template id="13885"]');
		}

        echo '<script>
                {
                    const getDataWebNearShowBtn = document.querySelectorAll(`[href="#data_webinar_form"]`);
                    const getDataWebNearForm = document.querySelector(`.data_en_wb`);
                    const getDataWebNearFormClose = document.querySelector(`.data_web_near_close`);
                    for(let eachWebNearBtn of getDataWebNearShowBtn){
                        eachWebNearBtn.addEventListener(`click`, function(e){
                            e.preventDefault();
                            getDataWebNearForm.setAttribute(`show_status`, true);
                        })
                    }
                    getDataWebNearFormClose.addEventListener(`click`, function(){
                        getDataWebNearForm.setAttribute(`show_status`, false);
                    })
                }
            </script>';
    }
}

add_action( 'wp_footer', 'webnear_from' );




// Add Global Variable
function add_global_variable(){
    $webinar_type = get_post_meta(get_the_ID(), 'webinar_type', true);
    $event_name = get_post_meta(get_the_ID(), 'event_name', true);
	$slot_type = get_post_meta(get_the_ID(), 'slot_type', true);
	$instructor_details = get_post_meta(get_the_ID(), 'instructor_details', true);
	$lead_magnet = get_post_meta(get_the_ID(), 'lead_magnet_value', true);

    if(!$webinar_type) $webinar_type = "REGULAR";
    echo "
        <script nitro-exclude>
            let webinarType = '{$webinar_type}';
            let pageEnventName = '{$event_name}'.trim();
			let slotType = '{$slot_type}';
			let instructorDetails = '{$instructor_details}';
			let leadMagnet = '{$lead_magnet}';
        </script>
    ";
}

add_action( "wp_head", "add_global_variable" );

//inaccessible to anonymous users
add_filter('rest_authentication_errors', function ($result) {
    if (true === $result || is_wp_error($result)) {
        return $result;
    }
    if (!is_user_logged_in()) {
        return new WP_Error('rest_not_logged_in', 'You must be logged in to access the REST API', array('status' => 401));
    }
    return $result;
});
