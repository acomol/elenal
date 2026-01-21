<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Leader_Logger {
	/**
	 * Log a lead submission.
	 *
	 * @param array  $lead_data    The lead data that was sent.
	 * @param array  $utm_data     The UTM data captured.
	 * @param string $referrer     The referrer URL.
	 * @param mixed  $api_response The response from the Leader API.
	 */
	public static function log_lead( $lead_data, $utm_data = array(), $referrer = '', $api_response = '' ) {
		global $wpdb;
		$table_name = $wpdb->prefix . 'leader_logs';
		
		$data = array(
			'lead_data'    => maybe_serialize( $lead_data ),
			'utm_data'     => maybe_serialize( $utm_data ),
			'referrer'     => sanitize_text_field( $referrer ),
			'ip_address'   => sanitize_text_field( $_SERVER['REMOTE_ADDR'] ),
			'user_agent'   => sanitize_text_field( isset( $_SERVER['HTTP_USER_AGENT'] ) ? $_SERVER['HTTP_USER_AGENT'] : '' ),
			'api_response' => maybe_serialize( $api_response ),
			'created_at'   => current_time( 'mysql' ),
		);
		
		$wpdb->insert( $table_name, $data );
	}
	
	/**
	 * Retrieve logged leads.
	 *
	 * @return array List of log entries.
	 */
  public static function get_logs() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'leader_logs';
    $dummy = 1;
    // This will result in "WHERE 1 = 1", which is safe.
    $query = $wpdb->prepare("SELECT * FROM $table_name WHERE %d = %d ORDER BY created_at DESC", $dummy, $dummy);
    $results = $wpdb->get_results( $query, ARRAY_A );
    return $results;
  }

}
