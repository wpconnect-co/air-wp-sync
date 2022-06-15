<?php

/**
 * Helper functions
 */
class Airtable_Sync_Helpers {
	/**
	 * Log message to file
	 */
	public static function log( $message ) {
		$file = fopen( WP_CONTENT_DIR . '/airtable-sync-' . date( 'Y-m-d' ) . '.log', 'a' );
		if ( ! is_string( $message ) ) {
			$message = var_export( $message, true );
		}
		fwrite( $file, "\n" . date( 'Y-m-d H:i:s' ) . ' :: ' . $message );
		fclose( $file );
	}

	/**
	 * Get properly formatted date for WP, with locale and timezone
	 */
	public static function get_formatted_date_time( $datetime ) {
		return wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), is_int( $datetime ) ? $datetime : strtotime( $datetime ) );
	}

	/**
	 * Get importer settings from post data
	 */
	public static function get_import_settings( $post ) {
		return json_decode( $post->post_content, true );
	}
}
