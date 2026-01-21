<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Remove plugin settings
delete_option( 'leaderintegration_settings' );

// Optionally, drop the custom logs table
global $wpdb;
$table_name = $wpdb->prefix . 'leader_logs';
$wpdb->query( "DROP TABLE IF EXISTS $table_name" );
