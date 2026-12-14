<?php
/**
 * Values shown on the settings page.
 *
 * @package tmufs
 */

defined( 'ABSPATH' ) || exit();

/**
 * Show a size the way people read it, e.g. "64 MB".
 *
 * @param int $bytes Size in bytes.
 * @return string
 */
function tmufs_readable_size( $bytes ) {
	return $bytes > 0 ? size_format( $bytes, $bytes % MB_IN_BYTES ? 1 : 0 ) : __( 'Unknown', 'themx-maximum-upload-file-size' );
}

/**
 * Show a time limit the way people read it. 0 means the server sets no limit.
 *
 * @param int $seconds Time limit in seconds.
 * @return string
 */
function tmufs_readable_time( $seconds ) {
	if ( $seconds <= 0 ) {
		return __( 'No limit', 'themx-maximum-upload-file-size' );
	}

	/* translators: %s: number of seconds. */
	return sprintf( _n( '%s second', '%s seconds', $seconds, 'themx-maximum-upload-file-size' ), number_format_i18n( $seconds ) );
}

/**
 * Largest upload the server accepts, in bytes.
 *
 * A file has to fit both PHP limits, so the smaller one counts. A
 * post_max_size of 0 means that limit is switched off.
 *
 * @return int
 */
function tmufs_hosting_limit() {
	$file_limit = (int) wp_convert_hr_to_bytes( ini_get( 'upload_max_filesize' ) );
	$post_limit = (int) wp_convert_hr_to_bytes( ini_get( 'post_max_size' ) );

	return $post_limit > 0 ? min( $file_limit, $post_limit ) : $file_limit;
}

/**
 * Print an (i) button. It opens the matching tmufs_help_text() box.
 *
 * @param string $id    ID of the help box.
 * @param string $topic What the help is about, for screen readers.
 * @return void
 */
function tmufs_help_button( $id, $topic ) {
	/* translators: %s: name of the setting being explained. */
	$label = sprintf( __( 'What is this? %s', 'themx-maximum-upload-file-size' ), $topic );
	?>
	<button type="button" class="tmufs-help-button" aria-expanded="false" aria-controls="<?php echo esc_attr( $id ); ?>" aria-label="<?php echo esc_attr( $label ); ?>" title="<?php esc_attr_e( 'What is this?', 'themx-maximum-upload-file-size' ); ?>"><span aria-hidden="true">i</span></button>
	<?php
}

/**
 * Print the explanation opened by tmufs_help_button().
 *
 * @param string $id         ID of the help box.
 * @param array  $paragraphs Plain text paragraphs.
 * @return void
 */
function tmufs_help_text( $id, $paragraphs ) {
	echo '<div class="tmufs-help-text" id="' . esc_attr( $id ) . '" hidden>';
	foreach ( $paragraphs as $paragraph ) {
		echo '<p>' . esc_html( $paragraph ) . '</p>';
	}
	echo '</div>';
}

$tmufs_recommended_size = 40 * MB_IN_BYTES;
$tmufs_recommended_time = 120;

$tmufs_wordpress_limit = (int) wp_max_upload_size();
$tmufs_hosting_limit   = tmufs_hosting_limit();
$tmufs_real_limit      = min( $tmufs_wordpress_limit, $tmufs_hosting_limit );
$tmufs_time_limit      = (int) ini_get( 'max_execution_time' );

/* translators: %s: recommended size, e.g. 40 MB. */
$tmufs_size_advice = sprintf( __( 'Low. We suggest at least %s.', 'themx-maximum-upload-file-size' ), tmufs_readable_size( $tmufs_recommended_size ) );

$tmufs_cards = [
	[
		'id'     => 'tmufs-help-wordpress-limit',
		'title'  => __( 'WordPress limit', 'themx-maximum-upload-file-size' ),
		'value'  => tmufs_readable_size( $tmufs_wordpress_limit ),
		'is_ok'  => $tmufs_wordpress_limit >= $tmufs_recommended_size,
		'advice' => $tmufs_size_advice,
		'help'   => [
			__( 'The biggest file WordPress will let you upload.', 'themx-maximum-upload-file-size' ),
			__( 'You control this one. Change it with the "Biggest file you want to upload" setting below.', 'themx-maximum-upload-file-size' ),
		],
	],
	[
		'id'     => 'tmufs-help-hosting-limit',
		'title'  => __( 'Hosting limit', 'themx-maximum-upload-file-size' ),
		'value'  => tmufs_readable_size( $tmufs_hosting_limit ),
		'is_ok'  => $tmufs_hosting_limit >= $tmufs_recommended_size,
		'advice' => $tmufs_size_advice,
		'help'   => [
			__( 'The biggest file your hosting company\'s server will accept.', 'themx-maximum-upload-file-size' ),
			__( 'The settings on this page cannot go above it. If it is too low, ask your hosting company to raise it.', 'themx-maximum-upload-file-size' ),
			__( 'Technical names: upload_max_filesize and post_max_size. We show the smaller of the two.', 'themx-maximum-upload-file-size' ),
		],
	],
	[
		'id'     => 'tmufs-help-time-limit',
		'title'  => __( 'Time limit', 'themx-maximum-upload-file-size' ),
		'value'  => tmufs_readable_time( $tmufs_time_limit ),
		'is_ok'  => $tmufs_time_limit <= 0 || $tmufs_time_limit >= $tmufs_recommended_time,
		/* translators: %s: recommended time, e.g. 120 seconds. */
		'advice' => sprintf( __( 'Low. We suggest at least %s.', 'themx-maximum-upload-file-size' ), tmufs_readable_time( $tmufs_recommended_time ) ),
		'help'   => [
			__( 'How long your website may work on one job before the server stops it.', 'themx-maximum-upload-file-size' ),
			__( 'Big files need more time, for example while WordPress makes smaller copies of a large photo. If the time runs out, the upload can fail.', 'themx-maximum-upload-file-size' ),
			__( 'Technical name: max_execution_time.', 'themx-maximum-upload-file-size' ),
		],
	],
];
