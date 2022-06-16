<?php

/**
 * Helper functions
 */
class Airtable_Sync_Helpers {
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
