<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

if ( ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html_e( 'You do not have sufficient permissions to access this page.', 'leader-integration' ) );
}

// Get current settings
$settings = get_option( 'leaderintegration_settings', array() );
$has_api_keys = !empty($settings['client_id']) && !empty($settings['integration_token']);
?>
<div class="wrap leader-integration-settings">
	<h1><span class="dashicons dashicons-admin-users" style="font-size: 30px; margin-right: 10px;"></span><?php esc_html_e( 'Leader Integration Settings', 'leader-integration' ); ?></h1>
	
	<div class="leader-integration-header">
		<div class="leader-card">
			<h2><?php esc_html_e('Connection Status', 'leader-integration'); ?></h2>
			<div class="leader-connection-status">
				<?php if ($has_api_keys): ?>
					<span class="leader-status leader-status-active">
						<span class="dashicons dashicons-yes-alt"></span>
						<?php esc_html_e('Connected', 'leader-integration'); ?>
					</span>
				<?php else: ?>
					<span class="leader-status leader-status-inactive">
						<span class="dashicons dashicons-warning"></span>
						<?php esc_html_e('Not Connected', 'leader-integration'); ?>
					</span>
				<?php endif; ?>
			</div>
			<p class="leader-connection-help">
				<?php if (!$has_api_keys): ?>
					<?php esc_html_e('Please enter your API credentials below to connect to Leader.', 'leader-integration'); ?>
				<?php else: ?>
					<?php esc_html_e('Your WordPress site is connected to Leader. You can manage your leads at', 'leader-integration'); ?>
					<a href="https://people-leads.com/" target="_blank">people-leads.com</a>
				<?php endif; ?>
			</p>
		</div>
	</div>

	<div class="leader-tabs">
		<nav class="nav-tab-wrapper">
			<a href="#settings-tab" class="nav-tab nav-tab-active"><?php esc_html_e('Settings', 'leader-integration'); ?></a>
			<a href="#help-tab" class="nav-tab"><?php esc_html_e('Help & Documentation', 'leader-integration'); ?></a>
		</nav>
		
		<div id="settings-tab" class="leader-tab-content active">
			<form method="post" action="options.php">
				<?php
					settings_fields( 'leaderintegration_settings_group' );
					do_settings_sections( 'leader-integration' );
					submit_button( esc_html__('Save Settings', 'leader-integration'), 'primary', 'submit', true, array('id' => 'leader-save-settings') );
				?>
			</form>
		</div>
		
		<div id="help-tab" class="leader-tab-content">
			<div class="leader-help-section">
				<h3><?php esc_html_e('Getting Started', 'leader-integration'); ?></h3>
				<p><?php esc_html_e('To use the Leader Integration plugin, you need to:', 'leader-integration'); ?></p>
				<ol>
					<li><?php esc_html_e('Register for an account at', 'leader-integration'); ?> <a href="https://people-leads.com/" target="_blank">people-leads.com</a></li>
					<li><?php esc_html_e('Obtain your Client ID and Integration Token from your Leader account', 'leader-integration'); ?></li>
					<li><?php esc_html_e('Enter those credentials in the Settings tab', 'leader-integration'); ?></li>
					<li><?php esc_html_e('Configure your Elementor forms to send leads to Leader', 'leader-integration'); ?></li>
				</ol>
			</div>
			
			<div class="leader-help-section">
				<h3><?php esc_html_e('Elementor Integration', 'leader-integration'); ?></h3>
				<p><?php esc_html_e('This plugin adds a new form action to Elementor Pro forms. To use it:', 'leader-integration'); ?></p>
				<ol>
					<li><?php esc_html_e('Edit a page with Elementor', 'leader-integration'); ?></li>
					<li><?php esc_html_e('Add a form widget or edit an existing one', 'leader-integration'); ?></li>
					<li><?php esc_html_e('Go to the "Actions After Submit" section', 'leader-integration'); ?></li>
					<li><?php esc_html_e('Add the "Leader Integration" action', 'leader-integration'); ?></li>
					<li><?php esc_html_e('Map your form fields to the Leader fields', 'leader-integration'); ?></li>
				</ol>
			</div>
			
			<div class="leader-help-section">
				<h3><?php esc_html_e('Need Help?', 'leader-integration'); ?></h3>
				<p><?php esc_html_e('If you encounter any issues or have questions, please contact Leader support at', 'leader-integration'); ?> <a href="mailto:support@people-leads.com">support@people-leads.com</a></p>
			</div>
		</div>
	</div>
</div>

<!-- Scripts and styles are now properly enqueued in class-leader-settings.php -->
