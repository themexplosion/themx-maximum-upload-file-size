<?php
/**
 * Settings page.
 *
 * @package tmufs
 */

defined( 'ABSPATH' ) || exit();

$tmufs_max_size = get_option( 'max_file_size' );
if ( ! $tmufs_max_size ) {
	$tmufs_max_size = 64 * 1024 * 1024;
}
$tmufs_max_size                 = $tmufs_max_size / 1024 / 1024;
$tmufs_upload_sizes             = [ 16, 32, 64, 128, 256, 512, 1024, 2048 ];
$tmufs_current_max_size         = self::get_closest( $tmufs_max_size, $tmufs_upload_sizes );
$tmufs_max_execution_time = get_option( 'tmufs_maximum_execution_time' ) != '' ? get_option( 'tmufs_maximum_execution_time' ) : ini_get( 'max_execution_time' );
$tmufs_hosting_is_lower   = $tmufs_hosting_limit > 0 && $tmufs_hosting_limit < $tmufs_wordpress_limit;
?>

<div class="wrap tmufs-wrapper">
	<h1><?php esc_html_e( 'Themx Maximum Upload File Size', 'themx-maximum-upload-file-size' ); ?></h1>

	<?php // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only decides whether to show a message. ?>
	<?php if ( isset( $_GET['max-size-updated'] ) ) : ?>
		<div class="notice-success notice is-dismissible">
			<p><?php esc_html_e( 'Your settings are saved.', 'themx-maximum-upload-file-size' ); ?></p>
		</div>
	<?php endif; ?>

	<div class="tmufs-summary <?php echo $tmufs_hosting_is_lower ? 'tmufs-summary-limited' : ''; ?>">
		<p class="tmufs-summary-main">
			<?php
			/* translators: %s: file size, e.g. 64 MB. */
			printf( esc_html__( 'Right now you can upload files up to %s.', 'themx-maximum-upload-file-size' ), '<strong>' . esc_html( tmufs_readable_size( $tmufs_real_limit ) ) . '</strong>' );
			?>
		</p>
		<?php if ( $tmufs_hosting_is_lower ) : ?>
			<p>
				<?php
				/* translators: 1: size chosen in WordPress, 2: size allowed by the hosting company. */
				printf( esc_html__( 'You chose %1$s in WordPress, but your hosting company only allows %2$s. Bigger files will fail until they raise their limit.', 'themx-maximum-upload-file-size' ), esc_html( tmufs_readable_size( $tmufs_wordpress_limit ) ), esc_html( tmufs_readable_size( $tmufs_hosting_limit ) ) );
				?>
			</p>
			<p><label for="tmufs-host-message"><?php esc_html_e( 'Copy this message and send it to your hosting company:', 'themx-maximum-upload-file-size' ); ?></label></p>
			<textarea id="tmufs-host-message" rows="4" readonly>
			<?php
			/* translators: 1: website address, 2: size in megabytes. */
			echo esc_textarea( sprintf( __( 'Hello, please raise the PHP limits upload_max_filesize and post_max_size to at least %2$dM for my website %1$s. Thank you.', 'themx-maximum-upload-file-size' ), home_url(), ceil( $tmufs_wordpress_limit / MB_IN_BYTES ) ) );
			?>
			</textarea>
		<?php else : ?>
			<p><?php esc_html_e( 'An upload must fit both the WordPress limit and the hosting limit, so the smaller one always wins.', 'themx-maximum-upload-file-size' ); ?></p>
		<?php endif; ?>
	</div>

	<p class="tmufs-hint"><?php esc_html_e( 'Not sure what something means? Click the (i) button next to it.', 'themx-maximum-upload-file-size' ); ?></p>

	<div class="tmufs-status-cards">
		<?php foreach ( $tmufs_cards as $tmufs_card ) : ?>
			<div class="tmufs-card">
				<div class="tmufs-heading">
					<h2><?php echo esc_html( $tmufs_card['title'] ); ?></h2>
					<?php tmufs_help_button( $tmufs_card['id'], $tmufs_card['title'] ); ?>
				</div>
				<?php tmufs_help_text( $tmufs_card['id'], $tmufs_card['help'] ); ?>
				<div class="<?php echo $tmufs_card['is_ok'] ? 'tmufs-success' : 'tmufs-warning'; ?>">
					<p class="tmufs-size">
						<span class="dashicons <?php echo $tmufs_card['is_ok'] ? 'dashicons-yes' : 'dashicons-warning'; ?>" aria-hidden="true"></span>
						<?php echo esc_html( $tmufs_card['value'] ); ?>
					</p>
					<p class="tmufs-advice"><?php echo esc_html( $tmufs_card['is_ok'] ? __( 'Good', 'themx-maximum-upload-file-size' ) : $tmufs_card['advice'] ); ?></p>
				</div>
			</div>
		<?php endforeach; ?>
	</div>

	<div class="tmufs-admin-form">
		<form method="post">
			<div class="tmufs-form-fields">
				<div class="tmufs-heading">
					<label for="tmufs_max_file_size_field"><?php esc_html_e( 'Biggest file you want to upload', 'themx-maximum-upload-file-size' ); ?></label>
					<?php tmufs_help_button( 'tmufs-help-size-field', __( 'Biggest file you want to upload', 'themx-maximum-upload-file-size' ) ); ?>
				</div>
				<?php
				tmufs_help_text(
					'tmufs-help-size-field',
					[
						__( 'Pick a size a little bigger than your largest file. For example, for a 100 MB video choose 128 MB.', 'themx-maximum-upload-file-size' ),
						__( '1 GB is the same as 1024 MB.', 'themx-maximum-upload-file-size' ),
						__( 'If you pick more than your hosting limit, files above the hosting limit will still fail.', 'themx-maximum-upload-file-size' ),
					]
				);
				?>
				<select id="tmufs_max_file_size_field" name="tmufs_max_file_size_field">
					<?php foreach ( $tmufs_upload_sizes as $tmufs_size ) : ?>
						<option value="<?php echo esc_attr( $tmufs_size ); ?>" <?php selected( $tmufs_size, $tmufs_current_max_size ); ?>><?php echo esc_html( tmufs_readable_size( $tmufs_size * MB_IN_BYTES ) ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="tmufs-form-fields">
				<div class="tmufs-heading">
					<label for="tmufs_max_execution_time_field"><?php esc_html_e( 'Time allowed for each job (in seconds)', 'themx-maximum-upload-file-size' ); ?></label>
					<?php tmufs_help_button( 'tmufs-help-time-field', __( 'Time allowed for each job', 'themx-maximum-upload-file-size' ) ); ?>
				</div>
				<?php
				tmufs_help_text(
					'tmufs-help-time-field',
					[
						__( 'How long WordPress may keep working on one job, such as handling a big file. Most websites are fine with 300 seconds (5 minutes).', 'themx-maximum-upload-file-size' ),
						__( 'Raise it if big uploads stop before they finish. 0 means no limit.', 'themx-maximum-upload-file-size' ),
						__( 'Some hosting companies do not let plugins change this. If nothing changes after saving, ask them to raise max_execution_time.', 'themx-maximum-upload-file-size' ),
					]
				);
				?>
				<input id="tmufs_max_execution_time_field" name="tmufs_maximum_execution_time" type="number" min="0" step="1" value="<?php echo esc_attr( $tmufs_max_execution_time ); ?>" aria-describedby="tmufs-time-examples">
				<p class="description" id="tmufs-time-examples"><?php esc_html_e( '300 = 5 minutes, 600 = 10 minutes, 1800 = 30 minutes', 'themx-maximum-upload-file-size' ); ?></p>
			</div>

			<?php wp_nonce_field( 'upload_max_file_size_action', 'upload_max_file_size_nonce' ); ?>
			<?php submit_button(); ?>
		</form>
	</div>
</div>
