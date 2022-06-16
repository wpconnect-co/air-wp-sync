<?php

/**
 * Atachment Source
 */
class Airtable_Sync_Attachment_Source {
	protected $importer = null;

	protected $attachment_ids = array();

	/**
	 * Constructor
	 */
	public function __construct() {
		add_filter( 'airtable_sync_import_record_fields', array( $this, 'convert_fields' ), 20, 2 );
		add_action( 'airtable_sync_import_record_after', array( $this, 'set_attachments_parent' ), 10, 4 );
	}

	public function convert_fields( $fields, $importer ) {
		$this->importer = $importer;
		foreach ( $fields as &$field ) {
			if ( is_array( $field ) && count( $field ) > 0 && is_array( $field[0] ) && array_key_exists( 'filename', $field[0] ) ) {
				// Attachment
				$field                = $this->import_medias( $field );
				$this->attachment_ids = $field;
			}
		}
		return $fields;
	}

	public function set_attachments_parent( $settings, $fields, $record, $post_id ) {
		foreach ( $this->attachment_ids as $attachment_id ) {
			wp_update_post(
				array(
					'ID'          => $attachment_id,
					'post_parent' => $post_id,
				)
			);
		}
		$this->attachment_ids = array();
	}

	/**
	 * Import medias
	 */
	protected function import_medias( $medias, $date = null ) {
		// Make sure we have an array of medias
		$medias         = ! is_array( $medias ) ? array( $medias ) : $medias;
		$attachment_ids = array();
		foreach ( $medias as $media ) {
			// Convert single url medias to object
			if ( is_string( $media ) ) {
				$media = (object) array(
					'id'       => $media,
					'url'      => $media,
					'filename' => $media,
				);
			}
			$attachment_id = $this->get_object_id_from_record_id( $media['id'], 'attachment' );
			if ( ! $attachment_id || $this->needs_update( $attachment_id, $media ) ) {
				$attachment_id = $this->import_media( $media, $date );
			}

			if ( false !== $attachment_id ) {
				$attachment_ids[] = $attachment_id;
			}
		}
		return $attachment_ids;
	}

	/**
	 * Log
	 */
	protected function log( $message, $level = 'log' ) {
		if ( $this->importer ) {
			$this->importer->log( $message, $level );
		}
	}

	/**
	 * Import a media
	 */
	protected function import_media( $media, $date = null ) {
		$this->log( sprintf( '- Import media %s', $media['id'] ) );
		$media_metas = array(
			'_airtable_sync_record_id'  => $media['id'],
			'_airtable_sync_hash'       => $this->generate_hash( $media ),
			'_airtable_sync_updated_at' => date( 'Y-m-d H:i:s' ),
		);
		// Check if media already exists
		$attachment_id = $this->get_object_id_from_record_id( $media['id'], 'attachment' );
		// If not, create it
		if ( ! $attachment_id ) {
			$this->log( sprintf( '- Create media %s', $media['id'] ) );
			$media_data = array(
				'post_date'   => $date,
				'post_title'  => $media['filename'],
				'post_author' => 0,
			);

			$filename = $media['filename'];

			// Force file extension from type field
			if ( ! empty( $media['type'] ) ) {
				$new_filename = pathinfo( sanitize_file_name( $media['filename'] ), PATHINFO_FILENAME );
				$mime_to_ext  = apply_filters(
					'getimagesize_mimes_to_exts',
					array(
						'image/jpeg' => 'jpg',
						'image/png'  => 'png',
						'image/gif'  => 'gif',
						'image/bmp'  => 'bmp',
						'image/tiff' => 'tif',
						'image/webp' => 'webp',
					)
				);
				// Get file extension from type
				if ( ! empty( $mime_to_ext[ $media['type'] ] ) ) {
					$extension = $mime_to_ext[ $media['type'] ];
					$filename  = "$new_filename.$extension";
				}
			}
			$result = $this->fetch_media( $media['url'], $filename, null, $media_data );
			if ( is_wp_error( $result ) ) {
				$this->log( sprintf( '- ERROR: %s', $result->get_error_message() ) );
			} else {
				$this->log( sprintf( '- Success media %s', $result ) );
				$attachment_id = $result;
			}
		}
		if ( $attachment_id ) {
			// Add media metas
			foreach ( $media_metas as $meta_key => $meta_value ) {
				update_post_meta( $attachment_id, $meta_key, $meta_value );
			}
		}
		return $attachment_id;
	}

	/**
	 * Fetch a media using WP core functions
	 */
	protected function fetch_media( $url, $filename = null, $desc = null, $post_data = array(), $post_meta = array() ) {
		require_once ABSPATH . 'wp-admin/includes/admin.php';

		if ( empty( $url ) || ! wp_http_validate_url( $url ) ) {
			return new WP_Error( 'airtable_sync_fetch_media_invalid_url', 'Invalid URL.' );
		}

		$attachment_id = false;

		// Download file to temp location
		$temp_file = download_url( $url );

		if ( empty( $filename ) ) {
			$filename = basename( urldecode( $url ) );
		}

		// Try to guess file extension from type field
		if ( ! pathinfo( $filename, PATHINFO_EXTENSION ) ) {
			$mime_to_ext = apply_filters(
				'getimagesize_mimes_to_exts',
				array(
					'image/jpeg' => 'jpg',
					'image/png'  => 'png',
					'image/gif'  => 'gif',
					'image/bmp'  => 'bmp',
					'image/tiff' => 'tif',
					'image/webp' => 'webp',
				)
			);
			// Get file mimie type
			$mime_type = wp_get_image_mime( $temp_file );
			// Get file extension from it
			if ( ! empty( $mime_to_ext[ $mime_type ] ) ) {
				$extension = $mime_to_ext[ $mime_type ];
				$filename .= ".$extension";
			}
		}

		$file_data = array(
			'name'     => $filename,
			'tmp_name' => $temp_file,
		);

		if ( is_wp_error( $file_data['tmp_name'] ) ) {
			return $file_data['tmp_name'];
		}
		// Let WP handle this
		$result = media_handle_sideload( $file_data, 0, $desc, $post_data );

		if ( is_wp_error( $result ) ) {
			unlink( $file_data['tmp_name'] );
			return $result;
		}

		$attachment_id = $result;
		foreach ( $post_meta as $meta_key => $meta_value ) {
			update_post_meta( $attachment_id, $meta_key, $meta_value );
		}
		return $attachment_id;
	}

	/**
	 * Get WP object id from AT record id
	 */
	protected function get_object_id_from_record_id( $record_id, $post_type ) {
		$objects = get_posts(
			array(
				'fields'      => 'ids',
				'post_type'   => $post_type,
				'post_status' => 'any',
				'meta_query'  => array(
					array(
						'key'   => '_airtable_sync_record_id',
						'value' => $record_id,
					),
				),
			)
		);
		return array_shift( $objects );
	}

	/**
	 * Compare hashes to check if WP object needs update
	 */
	protected function needs_update( $post_id, $record ) {
		return $this->generate_hash( $record ) !== $this->get_post_hash( $post_id );
	}

	/**
	 * Get stored post hash
	 */
	protected function get_post_hash( $post_id ) {
		return get_post_meta( $post_id, '_airtable_sync_hash', true );
	}

	/**
	 * Generate hash for given Airtable record
	 */
	protected function generate_hash( $record ) {
		return md5( wp_json_encode( $record ) );
	}
}

new Airtable_Sync_Attachment_Source();
