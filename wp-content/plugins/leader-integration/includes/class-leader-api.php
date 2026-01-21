<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Leader_API {
	/**
	 * Send lead data to Leader API.
	 *
	 * @param array  $lead_data  Associative array of lead data.
	 * @param array  $utm_data   Associative array of UTM data (optional).
	 * @param string $referrer   Referrer URL (optional).
	 * @return array Response from the API.
	 */
	public static function send_lead( $lead_data, $utm_data = array(), $referrer = '' ) {
		// Get stored settings
		$settings          = get_option( 'leaderintegration_settings' );
		$client_id         = isset( $settings['client_id'] ) ? $settings['client_id'] : '';
		$integration_token = isset( $settings['integration_token'] ) ? $settings['integration_token'] : '';
		
		// Append API credentials to the data
		$body = array(
			'client' => $client_id,
			'token'  => $integration_token,
		);
		
		// Merge lead data
		$body = array_merge( $body, $lead_data );
		
		// Append UTM data if available
		if ( ! empty( $utm_data ) ) {
			$body = array_merge( $body, $utm_data );
		}
		
		// Append referrer if UTMs are not available and if referrer tracking is enabled
		if ( empty( $utm_data ) && ! empty( $referrer ) && isset( $settings['enable_referrer'] ) && $settings['enable_referrer'] === 'yes' ) {
			$body['referrer'] = $referrer;
		}
		
		// Send the POST request to Leader API
		$response = wp_remote_post( 'https://app.weallleaders.co.il/index_api/leads', array(
			'body'      => $body,
			'timeout'   => 15,
			'sslverify' => false,
		) );
		
		if ( is_wp_error( $response ) ) {
			return array( 'error' => $response->get_error_message() );
		}
		
		$response_body = wp_remote_retrieve_body( $response );
		return array(
			'response'    => $response_body,
			'status_code' => wp_remote_retrieve_response_code( $response ),
		);
	}
	
	/**
	 * Test the connection to the Leader API.
	 *
	 * @param array $settings The API settings to test.
	 * @return WP_Error|bool True on success, WP_Error on failure.
	 */
	public function test_connection( $settings ) {
		if ( empty( $settings['client_id'] ) || empty( $settings['integration_token'] ) ) {
			return new WP_Error( 'missing_credentials', __( 'Client ID and Integration Token are required.', 'leader-integration' ) );
		}
		
		$response = wp_remote_post( 'https://app.weallleaders.co.il/index_api/test', array(
			'body' => array(
				'client' => $settings['client_id'],
				'token'  => $settings['integration_token'],
				'test'   => true
			),
			'timeout'   => 15,
			'sslverify' => false,
		) );
		
		if ( is_wp_error( $response ) ) {
			return $response;
		}
		
		$response_code = wp_remote_retrieve_response_code( $response );
		$response_body = wp_remote_retrieve_body( $response );
		
		if ( $response_code !== 200 ) {
			return new WP_Error( 
				'api_error',
				sprintf( 
					__( 'API returned error code: %s - %s', 'leader-integration' ),
					$response_code,
					$response_body
				)
			);
		}
		
		$json = json_decode( $response_body );
		
		if ( empty( $json ) || isset( $json->error ) ) {
			$error_message = isset( $json->error ) ? $json->error : __( 'Invalid response from API', 'leader-integration' );
			return new WP_Error( 'api_response_error', $error_message );
		}
		
		return true;
	}
}
