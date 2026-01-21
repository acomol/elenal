<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Leader_Setup_Wizard {
	
	private static $instance;
	
	/**
	 * Singleton instance.
	 */
	public static function instance() {
		if ( ! isset( self::$instance ) && ! ( self::$instance instanceof Leader_Setup_Wizard ) ) {
			self::$instance = new Leader_Setup_Wizard();
			self::$instance->init_hooks();
		}
		return self::$instance;
	}
	
	/**
	 * Initialize hooks.
	 */
	private function init_hooks() {
		add_action( 'admin_menu', array( $this, 'maybe_add_setup_wizard' ), 11 );
	}
	
	/**
	 * Add the setup wizard page if API settings are not configured.
	 */
	public function maybe_add_setup_wizard() {
		$settings = get_option( 'leaderintegration_settings' );
		if ( empty( $settings['client_id'] ) || empty( $settings['integration_token'] ) ) {
			add_submenu_page(
				null, // Hidden menu page
				__( 'Leader Setup Wizard', 'leader-integration' ),
				__( 'Leader Setup Wizard', 'leader-integration' ),
				'manage_options',
				'leaderintegration-setup-wizard',
				array( $this, 'render_setup_wizard' )
			);
			
			// Redirect to the setup wizard on first activation
			if ( ! isset( $_GET['page'] ) || $_GET['page'] !== 'leaderintegration-setup-wizard' ) {
				wp_redirect( admin_url( 'admin.php?page=leaderintegration-setup-wizard' ) );
				exit;
			}
		}
	}
	
	/**
	 * Render the setup wizard.
	 */
	public function render_setup_wizard() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		include LEADER_INTEGRATION_PLUGIN_DIR . 'templates/setup-wizard.php';
	}
}
