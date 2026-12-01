<?php
/**
 * Smash En Pump - Theme Functions and Custom Database Booking Setup
 */

if ( ! function_exists( 'smash_en_pump_setup' ) ) :
    function smash_en_pump_setup() {
        add_theme_support( 'automatic-feed-links' );
        add_theme_support( 'title-tag' );
        add_theme_support( 'post-thumbnails' );

        register_nav_menus( array(
            'primary' => __( 'Primary Menu', 'smash-en-pump' ),
        ) );

        add_theme_support( 'html5', array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        ) );
    }
endif;
add_action( 'after_setup_theme', 'smash_en_pump_setup' );

// Enqueue theme styles, fonts, Tailwind CDN, and scripts
function smash_en_pump_scripts() {
    wp_enqueue_style( 'smash-en-pump-style', get_stylesheet_uri(), array(), '1.0.0' );

    if ( file_exists( get_template_directory() . '/css/style.css' ) ) {
        wp_enqueue_style( 'smash-en-pump-custom', get_template_directory_uri() . '/css/style.css', array(), '1.0.0' );
    }

    wp_enqueue_style( 'smash-en-pump-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@800;900&display=swap', array(), null );

    wp_enqueue_script( 'tailwind-cdn', 'https://cdn.tailwindcss.com', array(), null, false );

    $tailwind_config = "
        tailwind.config = {
          theme: {
            extend: {
              fontFamily: {
                sans: ['Inter', 'sans-serif'],
                display: ['Montserrat', 'sans-serif'],
              },
              colors: {
                brandTeal: {
                  400: '#38bdf8',
                  500: '#2dd4bf',
                  600: '#14b8a6',
                  700: '#0d9488',
                }
              }
            }
          }
        }
    ";
    wp_add_inline_script( 'tailwind-cdn', $tailwind_config );

    if ( file_exists( get_template_directory() . '/js/main.js' ) ) {
        wp_enqueue_script( 'smash-en-pump-js', get_template_directory_uri() . '/js/main.js', array(), '1.2.1', true );
        
        // Pass theme directory URI to JavaScript so image paths resolve correctly
        wp_localize_script( 'smash-en-pump-js', 'smpThemeData', array(
            'templateUrl' => get_template_directory_uri()
        ));
    }
}
add_action( 'wp_enqueue_scripts', 'smash_en_pump_scripts' );


/**
 * Database & REST API Setup for Court Reservations (With Micro-Cents GCash Flow)
 */

// 1. Create or Update Custom Database Table (Adds status and rate columns)
function smp_create_or_update_booking_table() {
    $current_db_version = '1.2';
    if ( get_option( 'smp_db_version' ) === $current_db_version ) {
        return;
    }

    global $wpdb;
    $table_name = $wpdb->prefix . 'smp_bookings';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        customer_name varchar(255) NOT NULL,
        customer_email varchar(255) NOT NULL,
        court varchar(100) NOT NULL,
        booking_date date NOT NULL,
        time_slot varchar(50) NOT NULL,
        rate decimal(10,2) DEFAULT 350.00 NOT NULL,
        status varchar(20) DEFAULT 'pending' NOT NULL,
        created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
        PRIMARY KEY  (id)
    ) $charset_collate;";

    require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
    dbDelta( $sql );

    update_option( 'smp_db_version', $current_db_version );
}
add_action( 'init', 'smp_create_or_update_booking_table' );

// Helper to calculate base slot rate (₱350 off-peak, ₱400 peak after 4 PM)
function smp_calculate_slot_rate( $slot ) {
    $off_peak_rate = 350.00; // 06:00 AM - 04:00 PM
    $peak_rate     = 400.00; // 04:00 PM - 10:00 PM

    $peak_slots = array(
        '04:00 PM - 05:00 PM', '05:00 PM - 06:00 PM', '06:00 PM - 07:00 PM',
        '07:00 PM - 08:00 PM', '08:00 PM - 09:00 PM', '09:00 PM - 10:00 PM',
    );

    return in_array( $slot, $peak_slots, true ) ? $peak_rate : $off_peak_rate;
}

// 2. Register Custom REST API Endpoints
add_action( 'rest_api_init', function () {
    // 1. Create Pending Booking & Generate Micro-Cents Total
    register_rest_route( 'smp/v1', '/book-pending', array(
        'methods'             => 'POST',
        'callback'            => 'smp_handle_pending_booking',
        'permission_callback' => '__return_true',
    ));

    // 2. Confirm Booking after GCash Payment
    register_rest_route( 'smp/v1', '/confirm-payment', array(
        'methods'             => 'POST',
        'callback'            => 'smp_handle_confirm_payment',
        'permission_callback' => '__return_true',
    ));

    // 3. Fetch taken slots (Only counts CONFIRMED bookings)
    register_rest_route( 'smp/v1', '/booked-slots', array(
        'methods'             => 'GET',
        'callback'            => 'smp_get_booked_slots',
        'permission_callback' => '__return_true',
    ));

    // 4. Fetch all bookings for 4-week calendar dashboard
    register_rest_route( 'smp/v1', '/all-bookings', array(
        'methods'             => 'GET',
        'callback'            => 'smp_get_all_upcoming_bookings',
        'permission_callback' => '__return_true',
    ));
});

// 3. Handle Initial Submission (Creates Pending Bookings with Unique Micro-Cents)
function smp_handle_pending_booking( $request ) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'smp_bookings';

    $params   = $request->get_json_params();
    $name     = sanitize_text_field( $params['name'] ?? '' );
    $email    = sanitize_email( $params['email'] ?? '' );
    $bookings = $params['bookings'] ?? array();

    if ( empty( $name ) || empty( $email ) || empty( $bookings ) ) {
        return new WP_Error( 'invalid_data', 'Missing required user details or booking slots.', array( 'status' => 400 ) );
    }

    // Check if any requested slot is already confirmed
    foreach ( $bookings as $b ) {
        $court = sanitize_text_field( $b['court'] ?? '' );
        $date  = sanitize_text_field( $b['date'] ?? '' );
        $slot  = sanitize_text_field( $b['slot'] ?? '' );

        $exists = $wpdb->get_var( $wpdb->prepare(
            "SELECT COUNT(*) FROM $table_name WHERE court = %s AND booking_date = %s AND time_slot = %s AND status = 'confirmed'",
            $court, $date, $slot
        ));

        if ( $exists > 0 ) {
            return new WP_Error( 'slot_taken', "Sorry, {$slot} on {$date} ({$court}) is already taken.", array( 'status' => 409 ) );
        }
    }

    // Calculate base total amount
    $base_total = 0;
    foreach ( $bookings as $b ) {
        $base_total += smp_calculate_slot_rate( $b['slot'] );
    }

    // Generate a unique micro-cent offset (random number between 0.11 and 0.99)
    $micro_cent = 0;
    for ( $i = 0; $i < 10; $i++ ) {
        $rand_cents = mt_rand( 11, 99 ) / 100;
        $check_cents = $wpdb->get_var( $wpdb->prepare(
            "SELECT COUNT(*) FROM $table_name WHERE status = 'pending' AND (rate % 1) = %f",
            $rand_cents
        ));
        if ( $check_cents == 0 ) {
            $micro_cent = $rand_cents;
            break;
        }
    }
    if ( $micro_cent == 0 ) {
        $micro_cent = 0.45; // fallback
    }

    $inserted_ids = array();
    foreach ( $bookings as $index => $b ) {
        $court = sanitize_text_field( $b['court'] );
        $date  = sanitize_text_field( $b['date'] );
        $slot  = sanitize_text_field( $b['slot'] );
        $rate  = smp_calculate_slot_rate( $slot );

        if ( $index === 0 ) {
            $rate += $micro_cent;
        }

        $wpdb->insert(
            $table_name,
            array(
                'customer_name'  => $name,
                'customer_email' => $email,
                'court'          => $court,
                'booking_date'   => $date,
                'time_slot'      => $slot,
                'rate'           => $rate,
                'status'         => 'pending',
            ),
            array( '%s', '%s', '%s', '%s', '%s', '%f', '%s' )
        );

        $inserted_ids[] = $wpdb->insert_id;
    }

    $exact_total = $base_total + $micro_cent;

    return rest_ensure_response( array(
        'success'     => true,
        'booking_ids' => $inserted_ids,
        'exact_total' => number_format( $exact_total, 2, '.', '' ),
        'message'     => 'Pending reservation created. Please complete GCash payment.'
    ));
}

// 4. Confirm Payment Endpoint (Mark pending slots as confirmed)
function smp_handle_confirm_payment( $request ) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'smp_bookings';

    $params      = $request->get_json_params();
    $booking_ids = $params['booking_ids'] ?? array();

    if ( empty( $booking_ids ) ) {
        return new WP_Error( 'no_ids', 'No booking IDs provided.', array( 'status' => 400 ) );
    }

    foreach ( $booking_ids as $id ) {
        $wpdb->update(
            $table_name,
            array( 'status' => 'confirmed' ),
            array( 'id' => intval( $id ) ),
            array( '%s' ),
            array( '%d' )
        );
    }

    return rest_ensure_response( array(
        'success' => true,
        'message' => 'Payment verified and booking confirmed successfully!'
    ));
}

// 5. Fetch Booked Slots (Only confirmed bookings block availability)
function smp_get_booked_slots( $request ) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'smp_bookings';

    $date  = sanitize_text_field( $request->get_param( 'date' ) );
    $court = sanitize_text_field( $request->get_param( 'court' ) );

    if ( empty( $date ) || empty( $court ) ) {
        return new WP_Error( 'missing_params', 'Date and court are required.', array( 'status' => 400 ) );
    }

    $results = $wpdb->get_results( $wpdb->prepare(
        "SELECT time_slot FROM $table_name WHERE booking_date = %s AND court = %s AND status = 'confirmed'",
        $date, $court
    ));

    $booked_slots = array_map( function( $row ) {
        return $row->time_slot;
    }, $results );

    return rest_ensure_response( array(
        'success' => true,
        'booked'  => $booked_slots
    ));
}

// 6. Fetch Upcoming Bookings for Calendar Dashboard (Only confirmed bookings)
function smp_get_all_upcoming_bookings( $request ) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'smp_bookings';

    $today = current_time( 'Y-m-d' );
    $four_weeks_later = date( 'Y-m-d', strtotime( '+28 days', strtotime( $today ) ) );

    $results = $wpdb->get_results( $wpdb->prepare(
        "SELECT * FROM $table_name WHERE booking_date >= %s AND booking_date <= %s AND status = 'confirmed' ORDER BY booking_date ASC, time_slot ASC",
        $today, $four_weeks_later
    ));

    return rest_ensure_response( array(
        'success'  => true,
        'bookings' => $results
    ));
}

/**
 * Custom Admin Login Endpoint for Dashboard Modal
 */
add_action( 'rest_api_init', function () {
    register_rest_route( 'smp/v1', '/admin-login', array(
        'methods'             => 'POST',
        'callback'            => 'smp_handle_admin_login',
        'permission_callback' => '__return_true',
    ));
});

function smp_handle_admin_login( $request ) {
    $params   = $request->get_json_params();
    $username = sanitize_user( $params['username'] ?? '' );
    $password = $params['password'] ?? '';

    if ( empty( $username ) || empty( $password ) ) {
        return new WP_Error( 'missing_creds', 'Please enter both username and password.', array( 'status' => 400 ) );
    }

    // Authenticate against WordPress users
    $user = wp_signon( array(
        'user_login'    => $username,
        'user_password' => $password,
        'remember'      => true,
    ), is_ssl() );

    if ( is_wp_error( $user ) ) {
        return new WP_Error( 'invalid_login', 'Invalid username or password.', array( 'status' => 401 ) );
    }

    // Ensure the logged-in user is an Administrator
    if ( ! user_can( $user, 'manage_options' ) ) {
        wp_logout();
        return new WP_Error( 'unauthorized', 'Access denied. Administrator privileges required.', array( 'status' => 403 ) );
    }

    return rest_ensure_response( array(
        'success' => true,
        'message' => 'Login successful! Unlocking dashboard...'
    ));
}