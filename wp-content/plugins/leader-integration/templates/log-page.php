<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
if ( ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html_e( 'You do not have sufficient permissions to access this page.', 'leader-integration' ) );
}

$logs = Leader_Logger::get_logs();
?>
<div class="wrap">
	<h1><?php esc_html_e( 'Lead Logs', 'leader-integration' ); ?></h1>
	<?php if ( ! empty( $logs ) ) : ?>
		<table class="widefat fixed striped">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Date & Time', 'leader-integration' ); ?></th>
					<th><?php esc_html_e( 'Lead Data', 'leader-integration' ); ?></th>
					<th><?php esc_html_e( 'UTM Data', 'leader-integration' ); ?></th>
					<th><?php esc_html_e( 'Referrer', 'leader-integration' ); ?></th>
					<th><?php esc_html_e( 'IP Address', 'leader-integration' ); ?></th>
					<th><?php esc_html_e( 'User Agent', 'leader-integration' ); ?></th>
					<th><?php esc_html_e( 'API Response', 'leader-integration' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $logs as $log ) : ?>
					<tr>
						<td><?php echo esc_html( $log['created_at'] ); ?></td>
						<td><?php echo esc_html( is_array( maybe_unserialize( $log['lead_data'] ) ) ? json_encode( maybe_unserialize( $log['lead_data'] ) ) : $log['lead_data'] ); ?></td>
						<td><?php echo esc_html( is_array( maybe_unserialize( $log['utm_data'] ) ) ? json_encode( maybe_unserialize( $log['utm_data'] ) ) : $log['utm_data'] ); ?></td>
						<td><?php echo esc_html( $log['referrer'] ); ?></td>
						<td><?php echo esc_html( $log['ip_address'] ); ?></td>
						<td><?php echo esc_html( $log['user_agent'] ); ?></td>
						<td><?php echo esc_html( is_array( maybe_unserialize( $log['api_response'] ) ) ? json_encode( maybe_unserialize( $log['api_response'] ) ) : $log['api_response'] ); ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php else : ?>
		<p><?php esc_html_e( 'No logs found.', 'leader-integration' ); ?></p>
	<?php endif; ?>
</div>
