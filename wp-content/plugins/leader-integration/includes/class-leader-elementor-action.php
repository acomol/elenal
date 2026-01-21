<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Leader_Elementor_Action' ) ) {
	class Leader_Elementor_Action extends \ElementorPro\Modules\Forms\Classes\Action_Base {

		private static $instance;

		public static function instance() {
			if ( ! isset( self::$instance ) || ! ( self::$instance instanceof Leader_Elementor_Action ) ) {
				self::$instance = new Leader_Elementor_Action();
			}
			return self::$instance;
		}

		public function get_name() {
			return 'send_to_leader';
		}

		public function get_label() {
			return esc_html__( 'Send to Leader', 'leader-integration' );
		}

		// No additional settings, so leave the section empty.
		public function register_settings_section( $widget ) {}

		public function run( $record, $ajax_handler ) {
			$raw_fields = $record->get( 'fields' );
			$fields     = array();
      foreach ( $raw_fields as $id => $field ) {
        $fields[ $id ] = array(
          'title' => $field['title'],
          'value' => $field['value'],
          'type'  => $field['type'],
        );
      }

			// Capture UTM data from cookies.
			$utm_data = array();
			$utm_keys = array( 'utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content' );
			foreach ( $utm_keys as $key ) {
				if ( isset( $_COOKIE[ $key ] ) ) {
					$utm_data[ $key ] = sanitize_text_field( wp_unslash( $_COOKIE[ $key ] ) );
				}
			}

			// Get referrer if no UTMs are present.
			$referrer = '';
			if ( empty( $utm_data ) && isset( $_SERVER['HTTP_REFERER'] ) ) {
				$referrer = esc_url_raw( wp_unslash($_SERVER['HTTP_REFERER']) );
			}

			// Get permanent Leader and Service IDs from settings.
			$options = get_option( 'leaderintegration_settings' );
			$leader  = isset( $options['leader_id'] ) ? sanitize_text_field( $options['leader_id'] ) : '';
			$service = isset( $options['service_id'] ) ? sanitize_text_field( $options['service_id'] ) : '';

      // Set the $nameValue, according to the first field title that has any of the keywords: name, first, last, שם, פרטי, משפחה
      $nameValue = '';
      $nameKeywords = array('name', 'first', 'last', 'שם', 'פרטי', 'משפחה');
      foreach ($fields as $field) {
        foreach ($nameKeywords as $keyword) {
          if (stripos($field['title'], $keyword) !== false) {
            $nameValue = $field['value'];
            break;
          }
        }
        if ($nameValue !== '') {
          break;
        }
      }

      // Set the $phoneValue, according to the first field of type tel
      $phoneValue = '';
      foreach ($fields as $field) {
        if ($field['type'] === 'tel') {
          $phoneValue = $field['value'];
          break;
        }
      }

      // Set the $emailValue, according to the first field of type email
      $emailValue = '';
      foreach ($fields as $field) {
        if ($field['type'] === 'email') {
          $emailValue = $field['value'];
          break;
        }
      }

			// Build lead data.
			$lead_data = array(
				'name'     => $nameValue,
				'phone'    => $phoneValue,
				'email'    => $emailValue,
				'comments' => isset( $fields['comments'] ) ? sanitize_textarea_field( $fields['comments'] ) : '',
				'leader'   => $leader,
				'service'  => $service,
			);

			// Send the lead using the Leader API.
			$api_response = Leader_API::send_lead( $lead_data, $utm_data, $referrer );

			// Log the submission.
			Leader_Logger::log_lead( $lead_data, $utm_data, $referrer, $api_response );
		}

		public function on_export( $element ) {
			return $element;
		}
	}
}
