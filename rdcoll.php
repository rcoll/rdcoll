<?php
/*
Plugin Name: Garden Bridge
Author: Caleb Burks
Version: 0.1
*/

add_action( 'plugins_loaded', function() {
	if ( ! class_exists( 'Atomic_Persistent_Data' ) ) {
		return;
	}

	if ( true !== wp_cache_add( 'garden_bridge_jetpack_injection', 'locked', '', 60 ) ) {
		return;
	}

	$persistent_data = new Atomic_Persistent_Data();

	// Inject blog token.
	if ( isset( $persistent_data->jetpack_blog_token ) ) {
		$private_options = get_option( 'jetpack_private_options', array() );
		$private_options = is_array( $private_options ) ? $private_options : array();

		$private_options['blog_token'] = $persistent_data->jetpack_blog_token;
		update_option( 'jetpack_private_options', $private_options );
	}

	// Inject blog ID.
	if ( isset( $persistent_data->jetpack_blog_id ) ) {
		$jetpack_options = get_option( 'jetpack_options', array() );
		$jetpack_options = is_array( $jetpack_options ) ? $jetpack_options : array();

		$jetpack_options['id'] = $persistent_data->jetpack_blog_id;
		update_option( 'jetpack_options', $jetpack_options );
	}

	// Inject primary user token.
	if ( isset( $persistent_data->jetpack_primary_user_token ) ) {
		$private_options = get_option( 'jetpack_private_options', array() );
		$private_options = is_array( $private_options ) ? $private_options : array();

		if ( ! isset( $private_options['user_tokens'] ) || ! is_array( $private_options['user_tokens'] ) ) {
			$private_options['user_tokens'] = array();
		}

		// Assuming user ID 1 is the primary user for now.
		$user_id = 1;
		$private_options['user_tokens'][ $user_id ] = $persistent_data->jetpack_primary_user_token . '.' . $user_id;
		update_option( 'jetpack_private_options', $private_options );

		// Set as the master user (connection owner)
		$jetpack_options = get_option( 'jetpack_options', array() );
		$jetpack_options = is_array( $jetpack_options ) ? $jetpack_options : array();
		$jetpack_options['master_user'] = $user_id;
		update_option( 'jetpack_options', $jetpack_options );
	}
} );

// Enable Jetpack SSO module.
add_filter( 'default_option_jetpack_active_modules', function( $modules ) {
	$modules = is_array( $modules ) ? $modules : array();

	if ( ! in_array( 'sso', $modules, true ) ) {
		$modules[] = 'sso';
	}

	return $modules;
}, 10, 1 );

add_filter( 'option_jetpack_active_modules', function( $modules ) {
	$modules = is_array( $modules ) ? $modules : array();

	if ( ! in_array( 'sso', $modules, true ) ) {
		$modules[] = 'sso';
	}

	return $modules;
}, 10, 1 );

// Force enable "Match accounts using email addresses" setting.
add_filter( 'jetpack_sso_match_by_email', '__return_true' );
