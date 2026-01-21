<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Leader Settings Class
 * 
 * Handles all plugin settings and admin UI functionality.
 */
class Leader_Settings {
	/**
	 * Instance variable
	 *
	 * @var Leader_Settings
	 */
	private static $instance;
	
	/**
	 * Singleton instance.
	 *
	 * @return Leader_Settings
	 */
	public static function instance() {
		if ( ! isset( self::$instance ) || ! ( self::$instance instanceof Leader_Settings ) ) {
			self::$instance = new Leader_Settings();
			self::$instance->init_hooks();
		}
		return self::$instance;
	}
	
	/**
	 * Initialize hooks.
	 */
	private function init_hooks() {
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
		add_action( 'admin_notices', array( $this, 'display_api_credential_notice' ) );
	}
	
	/**
	 * Enqueue admin assets.
	 */
	public function enqueue_admin_assets($hook) {
		if ( strpos( $hook, 'leader-integration' ) === false && strpos( $hook, 'leaderintegration-logs' ) === false ) {
			return;
		}
		
		wp_enqueue_style(
			'leader-integration-admin',
			LEADER_INTEGRATION_PLUGIN_URL . 'assets/css/admin.css',
			array(),
			LEADER_INTEGRATION_PLUGIN_VERSION
		);
		
		wp_enqueue_script(
			'leader-integration-admin',
			LEADER_INTEGRATION_PLUGIN_URL . 'assets/js/admin.js',
			array('jquery'),
			LEADER_INTEGRATION_PLUGIN_VERSION,
			true
		);
	}
	
	/**
	 * Add admin menu items.
	 */
	public function add_admin_menu() {
		add_menu_page(
			esc_html__( 'Leader Integration', 'leader-integration' ),
			esc_html__( 'Leader', 'leader-integration' ),
			'manage_options',
			'leader-integration',
			array( $this, 'render_settings_page' ),
			'dashicons-admin-users'
		);
		
		add_submenu_page(
			'leader-integration',
			esc_html__( 'Settings', 'leader-integration' ),
			esc_html__( 'Settings', 'leader-integration' ),
			'manage_options',
			'leader-integration',
			array( $this, 'render_settings_page' )
		);
		
		add_submenu_page(
			'leader-integration',
			esc_html__( 'Lead Logs', 'leader-integration' ),
			esc_html__( 'Lead Logs', 'leader-integration' ),
			'manage_options',
			'leaderintegration-logs',
			array( $this, 'render_logs_page' )
		);
	}
	
	/**
	 * Display notice if API credentials are not set.
	 */
	public function display_api_credential_notice() {
		$screen = get_current_screen();
		if ( strpos( $screen->id, 'leader-integration' ) !== false ) {
			return; // Don't show on our settings page
		}
		
		$options = get_option( 'leaderintegration_settings' );
		if ( empty( $options['client_id'] ) || empty( $options['integration_token'] ) ) {
			?>
			<div class="notice notice-warning is-dismissible">
				<p>
					<?php 
					echo sprintf(
						/* translators: %s: Settings page URL */
						esc_html__( 'Leader Integration requires configuration. Please %s to complete setup.', 'leader-integration' ),
						'<a href="' . esc_url( admin_url( 'admin.php?page=leader-integration' ) ) . '">' . esc_html__( 'visit the settings page', 'leader-integration' ) . '</a>'
					); 
					?>
				</p>
			</div>
			<?php
		}
	}
	
	/**
	 * Register settings.
	 */
	public function register_settings() {
		register_setting( 
			'leaderintegration_settings_group', 
			'leaderintegration_settings', 
			array( $this, 'sanitize_settings' ) 
		);
		
		// API Settings Section
		add_settings_section(
			'wp_leader_api_section',
			esc_html__( 'API Connection', 'leader-integration' ),
			array( $this, 'api_section_callback' ),
			'leader-integration'
		);
		
		add_settings_field(
			'client_id',
			esc_html__( 'Client ID', 'leader-integration' ),
			array( $this, 'client_id_field' ),
			'leader-integration',
			'wp_leader_api_section'
		);
		
		add_settings_field(
			'integration_token',
			esc_html__( 'Integration Token', 'leader-integration' ),
			array( $this, 'integration_token_field' ),
			'leader-integration',
			'wp_leader_api_section'
		);
		
		// Configuration Section
		add_settings_section(
			'wp_leader_config_section',
			esc_html__( 'Additional Configuration', 'leader-integration' ),
			array( $this, 'config_section_callback' ),
			'leader-integration'
		);
		
		add_settings_field(
			'enable_referrer',
			esc_html__( 'Enable Referrer Tracking', 'leader-integration' ),
			array( $this, 'enable_referrer_field' ),
			'leader-integration',
			'wp_leader_config_section'
		);
		
		add_settings_field(
			'leader_id',
			esc_html__( 'Leader ID', 'leader-integration' ),
			array( $this, 'leader_id_field' ),
			'leader-integration',
			'wp_leader_config_section'
		);
		
		add_settings_field(
			'service_id',
			esc_html__( 'Service ID', 'leader-integration' ),
			array( $this, 'service_id_field' ),
			'leader-integration',
			'wp_leader_config_section'
		);
	}
	
	/**
	 * API section callback.
	 */
	public function api_section_callback() {
		echo '<p>' . esc_html__( 'Enter your Leader API credentials to connect your WordPress site with the Leader Lead Management System.', 'leader-integration' ) . '</p>';
	}
	
	/**
	 * Configuration section callback.
	 */
	public function config_section_callback() {
		echo '<p>' . esc_html__( 'Configure additional options for the integration.', 'leader-integration' ) . '</p>';
	}
	
	/**
	 * Sanitize settings.
	 *
	 * @param array $input Settings input.
	 * @return array Sanitized settings.
	 */
	public function sanitize_settings( $input ) {
		$sanitized = array();
		$sanitized['client_id']         = sanitize_text_field( $input['client_id'] );
		$sanitized['integration_token'] = sanitize_text_field( $input['integration_token'] );
		$sanitized['enable_referrer']   = ( isset( $input['enable_referrer'] ) && 'yes' === $input['enable_referrer'] ) ? 'yes' : 'no';
		$sanitized['leader_id']         = sanitize_text_field( $input['leader_id'] );
		$sanitized['service_id']        = sanitize_text_field( $input['service_id'] );
		
		// Test API connection if credentials are provided
		if ( !empty($sanitized['client_id']) && !empty($sanitized['integration_token']) ) {
			$api = new Leader_API();
			$test_result = $api->test_connection($sanitized);
			
			if ( is_wp_error($test_result) ) {
				add_settings_error(
					'leaderintegration_settings',
					'api-connection-error',
					sprintf(
						/* translators: %s: error message */
						esc_html__('API Connection Error: %s', 'leader-integration'),
						$test_result->get_error_message()
					),
					'error'
				);
			} else {
				add_settings_error(
					'leaderintegration_settings',
					'api-connection-success',
					esc_html__('API Connection Successful!', 'leader-integration'),
					'success'
				);
			}
		}
		
		return $sanitized;
	}
	
	/**
	 * Client ID field.
	 */
	public function client_id_field() {
		$options   = get_option( 'leaderintegration_settings' );
		$client_id = isset( $options['client_id'] ) ? esc_attr( $options['client_id'] ) : '';
		?>
		<input 
			type="text" 
			id="leader_client_id" 
			name="leaderintegration_settings[client_id]" 
			value="<?php echo esc_attr( $client_id ); ?>" 
			class="regular-text" 
			required
		/>
		<p class="description">
			<?php esc_html_e( 'Your unique client identifier from Leader.', 'leader-integration' ); ?>
		</p>
		<?php
	}
	
	/**
	 * Integration token field.
	 */
	public function integration_token_field() {
		$options           = get_option( 'leaderintegration_settings' );
		$integration_token = isset( $options['integration_token'] ) ? esc_attr( $options['integration_token'] ) : '';
		?>
		<input 
			type="text" 
			id="leader_integration_token" 
			name="leaderintegration_settings[integration_token]" 
			value="<?php echo esc_attr($integration_token); ?>" 
			class="regular-text" 
			required
		/>
		<p class="description">
			<?php esc_html_e( 'Authentication token for the Leader API.', 'leader-integration' ); ?>
		</p>
		<?php
	}
	
	/**
	 * Enable referrer field.
	 */
	public function enable_referrer_field() {
		$options         = get_option( 'leaderintegration_settings' );
		$enable_referrer = isset( $options['enable_referrer'] ) ? esc_attr( $options['enable_referrer'] ) : 'yes';
		?>
		<select name="leaderintegration_settings[enable_referrer]" id="leader_enable_referrer">
			<option value="yes" <?php selected( $enable_referrer, 'yes' ); ?>><?php esc_html_e( 'Yes', 'leader-integration' ); ?></option>
			<option value="no" <?php selected( $enable_referrer, 'no' ); ?>><?php esc_html_e( 'No', 'leader-integration' ); ?></option>
		</select>
		<p class="description">
			<?php esc_html_e( 'Track and send referrer information to Leader.', 'leader-integration' ); ?>
		</p>
		<?php
	}
	
	/**
	 * Leader ID field.
	 */
	public function leader_id_field() {
		$options   = get_option( 'leaderintegration_settings' );
		$leader_id = isset( $options['leader_id'] ) ? esc_attr( $options['leader_id'] ) : '';
		?>
		<input 
			type="text" 
			id="leader_id" 
			name="leaderintegration_settings[leader_id]" 
			value="<?php echo esc_attr($leader_id); ?>" 
			class="regular-text" 
		/>
		<p class="description">
			<?php esc_html_e( 'Optional: Your Leader ID for tracking purposes.', 'leader-integration' ); ?>
		</p>
		<?php
	}
	
	/**
	 * Service ID field.
	 */
	public function service_id_field() {
		$options    = get_option( 'leaderintegration_settings' );
		$service_id = isset( $options['service_id'] ) ? esc_attr( $options['service_id'] ) : '';
		?>
		<input 
			type="text" 
			id="leader_service_id" 
			name="leaderintegration_settings[service_id]" 
			value="<?php echo esc_attr($service_id); ?>" 
			class="regular-text" 
		/>
		<p class="description">
			<?php esc_html_e( 'Optional: The service identifier in Leader.', 'leader-integration' ); ?>
		</p>
		<?php
	}
	
	/**
	 * Render settings page.
	 */
	public function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		include LEADER_INTEGRATION_PLUGIN_DIR . 'templates/settings-page.php';
	}
	
	/**
	 * Render logs page.
	 */
	public function render_logs_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		include LEADER_INTEGRATION_PLUGIN_DIR . 'templates/log-page.php';
	}
}
