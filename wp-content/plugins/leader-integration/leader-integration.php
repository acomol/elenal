<?php
/*
Plugin Name: Leader Integration
Plugin URI:  https://people-leads.com/
Description: Integrates Leader Lead Management System with WordPress and Elementor.
Version:     1.0.0
Author:      meame69
License:     GPL2
Text Domain: leader-integration
*/

// Abort if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define constants.
define( 'LEADER_INTEGRATION_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'LEADER_INTEGRATION_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'LEADER_INTEGRATION_PLUGIN_VERSION', '1.0.0' );
define( 'LEADER_INTEGRATION_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

// Include required files.
require_once LEADER_INTEGRATION_PLUGIN_DIR . 'includes/class-leader-api.php';
require_once LEADER_INTEGRATION_PLUGIN_DIR . 'includes/class-leader-settings.php';
require_once LEADER_INTEGRATION_PLUGIN_DIR . 'includes/class-leader-logger.php';

/**
 * Activation hook.
 */
function leader_integration_activate() {
	global $wpdb;
	
	// Create logs table
	$table_name     = $wpdb->prefix . 'leader_logs';
	$charset_collate = $wpdb->get_charset_collate();
	$sql            = "CREATE TABLE $table_name (
	  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
	  lead_data longtext NOT NULL,
	  utm_data longtext NULL,
	  referrer varchar(255) NULL,
	  ip_address varchar(100) NULL,
	  user_agent varchar(255) NULL,
	  created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
	  api_response longtext NULL,
	  PRIMARY KEY  (id)
	) $charset_collate;";
	
	require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
	dbDelta( $sql );
	
	// Set default options if not already set.
	if ( false === get_option( 'leader_integration_settings' ) ) {
		add_option( 'leader_integration_settings', array(
			'client_id'         => '',
			'integration_token' => '',
			'enable_referrer'   => 'yes',
			'leader_id'         => '',
			'service_id'        => '',
		) );
	}
	
	// Set activation flag for redirect
	set_transient( 'leader_integration_activation_redirect', true, 30 );
}
register_activation_hook( __FILE__, 'leader_integration_activate' );

/**
 * Deactivation hook.
 */
function leader_integration_deactivate() {
	// Optional cleanup on deactivation.
	delete_transient( 'leader_integration_activation_redirect' );
}
register_deactivation_hook( __FILE__, 'leader_integration_deactivate' );

/**
 * Initialize settings.
 */
function leader_integration_init() {
	Leader_Settings::instance();
	
	// Handle activation redirect
	if ( get_transient( 'leader_integration_activation_redirect' ) ) {
		delete_transient( 'leader_integration_activation_redirect' );
		if ( ! isset( $_GET['activate-multi'] ) ) {
			wp_safe_redirect( admin_url( 'admin.php?page=leader-integration' ) );
			exit;
		}
	}
}
add_action( 'plugins_loaded', 'leader_integration_init' );

/**
 * Register plugin action links.
 * 
 * @param array $links Default plugin action links.
 * @return array Modified plugin action links.
 */
function leader_integration_plugin_action_links( $links ) {
	$settings_link = '<a href="' . admin_url( 'admin.php?page=leader-integration' ) . '">' . esc_html__( 'Settings', 'leader-integration' ) . '</a>';
	array_unshift( $links, $settings_link );
	return $links;
}
add_filter( 'plugin_action_links_' . LEADER_INTEGRATION_PLUGIN_BASENAME, 'leader_integration_plugin_action_links' );

/**
 * Register our Elementor action.
 */
add_action( 'elementor_pro/forms/actions/register', function( $form_actions_registrar ) {
	require_once LEADER_INTEGRATION_PLUGIN_DIR . 'includes/class-leader-elementor-action.php';
	$form_actions_registrar->register( Leader_Elementor_Action::instance() );
} );
