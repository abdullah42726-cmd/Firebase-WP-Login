<?php
if ( ! defined( 'WPINC' ) ) {
	die;
}

add_action( 'admin_menu', 'firebase_wp_login_add_admin_menu' );
add_action( 'admin_init', 'firebase_wp_login_settings_init' );

function firebase_wp_login_add_admin_menu() {
	add_options_page(
		'Firebase Login',
		'Firebase Login',
		'manage_options',
		'firebase-wp-login',
		'firebase_wp_login_options_page'
	);
}

function firebase_wp_login_settings_init() {
	register_setting( 'firebase_wp_login_plugin_page', 'firebase_api_key' );
	register_setting( 'firebase_wp_login_plugin_page', 'firebase_auth_domain' );
	register_setting( 'firebase_wp_login_plugin_page', 'firebase_project_id' );
	register_setting( 'firebase_wp_login_plugin_page', 'firebase_app_id' );

	add_settings_section(
		'firebase_wp_login_plugin_page_section',
		__( 'Firebase Credentials setup', 'firebase-wp-login' ),
		'firebase_wp_login_settings_section_callback',
		'firebase_wp_login_plugin_page'
	);

	add_settings_field(
		'firebase_api_key',
		__( 'API Key', 'firebase-wp-login' ),
		'firebase_wp_login_api_key_render',
		'firebase_wp_login_plugin_page',
		'firebase_wp_login_plugin_page_section'
	);

	add_settings_field(
		'firebase_auth_domain',
		__( 'Auth Domain', 'firebase-wp-login' ),
		'firebase_wp_login_auth_domain_render',
		'firebase_wp_login_plugin_page',
		'firebase_wp_login_plugin_page_section'
	);

	add_settings_field(
		'firebase_project_id',
		__( 'Project ID', 'firebase-wp-login' ),
		'firebase_wp_login_project_id_render',
		'firebase_wp_login_plugin_page',
		'firebase_wp_login_plugin_page_section'
	);

	add_settings_field(
		'firebase_app_id',
		__( 'App ID', 'firebase-wp-login' ),
		'firebase_wp_login_app_id_render',
		'firebase_wp_login_plugin_page',
		'firebase_wp_login_plugin_page_section'
	);
}

function firebase_wp_login_api_key_render() {
	$options = get_option( 'firebase_api_key' );
	?>
	<input type='text' name='firebase_api_key' value='<?php echo esc_attr( $options ); ?>' class="regular-text" />
	<?php
}

function firebase_wp_login_auth_domain_render() {
	$options = get_option( 'firebase_auth_domain' );
	?>
	<input type='text' name='firebase_auth_domain' value='<?php echo esc_attr( $options ); ?>' class="regular-text" />
	<?php
}

function firebase_wp_login_project_id_render() {
	$options = get_option( 'firebase_project_id' );
	?>
	<input type='text' name='firebase_project_id' value='<?php echo esc_attr( $options ); ?>' class="regular-text" />
	<?php
}

function firebase_wp_login_app_id_render() {
	$options = get_option( 'firebase_app_id' );
	?>
	<input type='text' name='firebase_app_id' value='<?php echo esc_attr( $options ); ?>' class="regular-text" />
	<?php
}

function firebase_wp_login_settings_section_callback() {
	echo __( 'Enter your Firebase project details below. You can find these in your Firebase Console under Project Settings -> Web App.', 'firebase-wp-login' );
}

function firebase_wp_login_options_page() {
	?>
	<div class="wrap">
		<h2>Firebase Options</h2>
		<form action='options.php' method='post'>

			<?php
			settings_fields( 'firebase_wp_login_plugin_page' );
			do_settings_sections( 'firebase_wp_login_plugin_page' );
			submit_button();
			?>

		</form>
	</div>
	<?php
}
