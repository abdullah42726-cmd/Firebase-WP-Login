<?php
if ( ! defined( 'WPINC' ) ) {
	die;
}

add_action( 'wp_ajax_nopriv_firebase_verify_token', 'firebase_wp_login_verify_token' );
add_action( 'wp_ajax_firebase_verify_token', 'firebase_wp_login_verify_token' );

function firebase_wp_login_verify_token() {
    // Check nonce
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'firebase_wp_login_nonce' ) ) {
        wp_send_json_error( array( 'message' => 'Invalid nonce.' ) );
    }

    if ( ! isset( $_POST['token'] ) ) {
        wp_send_json_error( array( 'message' => 'No token provided.' ) );
    }

    $id_token = sanitize_text_field( wp_unslash( $_POST['token'] ) );
    $api_key  = get_option( 'firebase_api_key' );

    if ( ! $api_key ) {
        wp_send_json_error( array( 'message' => 'Firebase API key not configured.' ) );
    }

    // Verify token using Firebase REST API
    $verify_url = 'https://identitytoolkit.googleapis.com/v1/accounts:lookup?key=' . $api_key;
    
    $response = wp_remote_post( $verify_url, array(
        'body'    => json_encode( array( 'idToken' => $id_token ) ),
        'headers' => array( 'Content-Type' => 'application/json' ),
    ) );

    if ( is_wp_error( $response ) ) {
        wp_send_json_error( array( 'message' => 'Error communicating with Firebase.' ) );
    }

    $body = wp_remote_retrieve_body( $response );
    $data = json_decode( $body, true );

    if ( isset( $data['error'] ) ) {
        wp_send_json_error( array( 'message' => $data['error']['message'] ?? 'Invalid token.' ) );
    }

    if ( ! isset( $data['users'] ) || empty( $data['users'] ) ) {
        wp_send_json_error( array( 'message' => 'Firebase user not found.' ) );
    }

    $firebase_user = $data['users'][0];
    
    if ( ! isset( $firebase_user['email'] ) ) {
         wp_send_json_error( array( 'message' => 'No email associated with this Firebase account.' ) );
    }

    $email = sanitize_email( $firebase_user['email'] );
    
    // Check if user exists in WP
    $user = get_user_by( 'email', $email );

    if ( ! $user ) {
        // Create user
        // Generate a random password since they login via Firebase
        $random_password = wp_generate_password( 24, true, true );

        $username = sanitize_user( current( explode( '@', $email ) ), true );
        
        // Ensure username is unique
        $append = '';
        while ( username_exists( $username . $append ) ) {
            $append = (int) $append + 1;
        }
        $username .= $append;

        $user_id = wp_create_user( $username, $random_password, $email );

        if ( is_wp_error( $user_id ) ) {
            wp_send_json_error( array( 'message' => 'Failed to create WP user: ' . $user_id->get_error_message() ) );
        }

        $user = get_user_by( 'id', $user_id );
        
        // Setup display name if available
        if ( isset( $firebase_user['displayName'] ) ) {
            $name_parts = explode(' ', $firebase_user['displayName'], 2);
            $first_name = $name_parts[0] ?? '';
            $last_name = $name_parts[1] ?? '';
            
            wp_update_user( array(
                'ID' => $user_id,
                'first_name' => $first_name,
                'last_name' => $last_name,
                'display_name' => $firebase_user['displayName']
            ));
        }
    }

    // Log the user in
    wp_set_current_user( $user->ID );
    wp_set_auth_cookie( $user->ID, true );
    do_action( 'wp_login', $user->user_login, $user );

    // Check where they should be redirected
    $redirect_url = home_url();
    
    // Check if redirect query arg exists (for /wp-login.php?redirect_to=...)
    if ( isset( $_POST['redirect_to'] ) && ! empty( $_POST['redirect_to'] ) ) {
        $redirect_url = esc_url_raw( wp_unslash( $_POST['redirect_to'] ) );
    } else {
        // For checkout or my-account we'll just return true and let JS handle redirect/reload
        if ( isset( $_POST['is_wc'] ) && $_POST['is_wc'] == '1' ) {
            wp_send_json_success( array( 'reload' => true ) );
        }
        
        // otherwise maybe go to my account page
        if ( function_exists( 'wc_get_page_permalink' ) ) {
            $redirect_url = wc_get_page_permalink( 'myaccount' );
        }
    }

    wp_send_json_success( array( 'redirect' => $redirect_url ) );
}
