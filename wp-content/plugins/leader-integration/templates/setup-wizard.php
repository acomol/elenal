<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
if ( ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'leader-integration' ) );
}

if ( isset( $_POST['wp_leader_setup'] ) && check_admin_referer( 'wp_leader_setup_nonce' ) ) {
	$client_id         = sanitize_text_field( $_POST['client_id'] );
	$integration_token = sanitize_text_field( $_POST['integration_token'] );
	$settings          = array(
		'client_id'         => $client_id,
		'integration_token' => $integration_token,
		'enable_referrer'   => 'yes',
		'leader_id'         => sanitize_text_field( $_POST['leader_id'] ?? '' ),
		'service_id'        => sanitize_text_field( $_POST['service_id'] ?? '' ),
	);
	update_option( 'leaderintegration_settings', $settings );
	echo '<div class="updated"><p>' . esc_html__( 'Settings saved successfully. You can now proceed to use the plugin.', 'leader-integration' ) . '</p></div>';
	echo '<a href="' . esc_url( admin_url( 'admin.php?page=leader-integration' ) ) . '" class="button button-primary">' . esc_html__( 'Go to Settings', 'leader-integration' ) . '</a>';
	return;
}
?>
<div class="wrap">
	<h1><?php esc_html_e( 'Leader Setup Wizard', 'leader-integration' ); ?></h1>
	<form method="post">
		<?php wp_nonce_field( 'wp_leader_setup_nonce' ); ?>
		<table class="form-table">
			<tr>
				<th scope="row"><label for="client_id"><?php esc_html_e( 'Client ID', 'leader-integration' ); ?></label></th>
				<td><input name="client_id" type="text" id="client_id" value="" class="regular-text" required /></td>
			</tr>
			<tr>
				<th scope="row"><label for="integration_token"><?php esc_html_e( 'Integration Token', 'leader-integration' ); ?></label></th>
				<td><input name="integration_token" type="text" id="integration_token" value="" class="regular-text" required /></td>
			</tr>
      <tr>
				<th scope="row"><label for="leader_id"><?php esc_html_e( 'Leader ID', 'leader-integration' ); ?></label></th>
				<td><input name="leader_id" type="text" id="leader_id" value="" class="regular-text" /></td>
			</tr>
      <tr>
				<th scope="row"><label for="service_id"><?php esc_html_e( 'Service ID', 'leader-integration' ); ?></label></th>
				<td><input name="service_id" type="text" id="service_id" value="" class="regular-text" /></td>
			</tr>
		</table>
		<?php submit_button( esc_html__( 'Save & Continue', 'leader-integration' ) ); ?>
	</form>
</div>
