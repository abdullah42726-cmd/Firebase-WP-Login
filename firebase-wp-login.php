<?php
/**
 * Plugin Name: Firebase WP Login
 * Plugin URI:  https://github.com/
 * Description: Integrates Firebase Authentication for WordPress and WooCommerce for easy login and registration.
 * Version:     1.1.9
 * Author:      Abdullah Hasan
 * Author URI:  https://github.com/
 * License:     GPL-2.0+
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

// Define plugin constants
define( 'FIREBASE_WP_LOGIN_VERSION', '1.1.9' );
define( 'FIREBASE_WP_LOGIN_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'FIREBASE_WP_LOGIN_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// Include required files
require_once FIREBASE_WP_LOGIN_PLUGIN_DIR . 'admin/settings.php';
require_once FIREBASE_WP_LOGIN_PLUGIN_DIR . 'includes/ajax-handler.php';

// Enqueue scripts and styles
add_action( 'wp_enqueue_scripts', 'firebase_wp_login_enqueue_scripts' );
add_action( 'login_enqueue_scripts', 'firebase_wp_login_enqueue_scripts' );

function firebase_wp_login_enqueue_scripts() {
    $api_key    = get_option( 'firebase_api_key' );
    $auth_domain= get_option( 'firebase_auth_domain' );
    $project_id = get_option( 'firebase_project_id' );
    $app_id     = get_option( 'firebase_app_id' );

    if ( ! $api_key || ! $auth_domain || ! $project_id || ! $app_id ) {
        return;
    }

    // Is it login page, WC My Account, WC Checkout, or an Ultimate Member page?
    $is_login = in_array( $GLOBALS['pagenow'], array( 'wp-login.php', 'wp-register.php' ) );
    $is_wc_my_account = function_exists( 'is_account_page' ) && is_account_page();
    $is_wc_checkout = function_exists( 'is_checkout' ) && is_checkout();
    $is_um_page = function_exists('um_is_core_page') && um_is_core_page('login') || (function_exists('um_is_core_page') && um_is_core_page('register'));

    // Broaden coverage because shortcodes could literally be anywhere, but keep it mostly safe:
    if ( $is_login || $is_wc_my_account || $is_wc_checkout || $is_um_page || ! is_admin() ) {
        wp_enqueue_style( 'firebase-wp-login-style', FIREBASE_WP_LOGIN_PLUGIN_URL . 'assets/style.css', array(), FIREBASE_WP_LOGIN_VERSION );

        // Enqueue Firebase SDK modules (Compat libraries for simplicity without build tools)
        wp_enqueue_script( 'firebase-app', 'https://www.gstatic.com/firebasejs/10.9.0/firebase-app-compat.js', array(), '10.9.0', true );
        wp_enqueue_script( 'firebase-auth', 'https://www.gstatic.com/firebasejs/10.9.0/firebase-auth-compat.js', array('firebase-app'), '10.9.0', true );
        
        // Enqueue custom script
        wp_enqueue_script( 'firebase-wp-login-script', FIREBASE_WP_LOGIN_PLUGIN_URL . 'assets/firebase-auth.js', array( 'jquery', 'firebase-auth' ), FIREBASE_WP_LOGIN_VERSION, true );
        
        wp_localize_script( 'firebase-wp-login-script', 'firebaseWpLoginData', array(
            'ajax_url'    => admin_url( 'admin-ajax.php' ),
            'nonce'       => wp_create_nonce( 'firebase_wp_login_nonce' ),
            'api_key'     => $api_key,
            'auth_domain' => $auth_domain,
            'project_id'  => $project_id,
            'app_id'      => $app_id
        ) );
    }
}

// Inject buttons to WP login form
add_action( 'login_form', 'firebase_wp_login_render_buttons' );
add_action( 'register_form', 'firebase_wp_login_render_buttons' );

// Inject buttons to WC forms
add_action( 'woocommerce_login_form_end', 'firebase_wp_login_render_buttons' );
add_action( 'woocommerce_register_form_end', 'firebase_wp_login_render_buttons' );
add_action( 'woocommerce_checkout_before_customer_details', 'firebase_wp_login_render_buttons_checkout', 10 );

// Inject buttons to Ultimate Member forms
add_action( 'um_after_login_fields', 'firebase_wp_login_render_buttons' );
add_action( 'um_after_register_fields', 'firebase_wp_login_render_buttons' );

function firebase_wp_login_render_buttons() {
    echo '<div class="firebase-wp-login-container"></div>';
}

function firebase_wp_login_render_buttons_checkout() {
    if ( ! is_user_logged_in() ) {
        echo '<div class="firebase-wp-login-container"></div>';
    }
}
