<?php

/**
 * Importer
 */
class Airtable_Sync_Importer {
	/** @var array Settings */
	public $settings = array();

	/** @var Airtable_Sync_Airtable_Api_Client Api Client */
	protected $api_client;

	protected $lock_file;

	/**
	 * Constructor
	 */
	public function __construct( $post ) {
		$this->load_settings( $post );
		$this->schedule_cron_event();
	}

	/**
	 * Load importer settings from post object
	 */
	protected function load_settings( $post ) {
		$settings = array(
			'id'    => $post->ID,
			'slug'  => $post->post_name,
			'title' => $post->post_title,
		);

		$raw_settings = Airtable_Sync_Helpers::get_import_settings( $post );

		if ( is_null( $raw_settings ) ) {
			throw new Exception( 'Cannot decode connection settings' );
		}

		$required_keys = array(
			'app_id',
			'api_key',
			'table',
			'post_type',
			'post_status',
			'post_author',
		);

		foreach ( $required_keys as $required_key ) {
			if ( empty( $raw_settings[ $required_key ] ) ) {
				throw new Exception( "Missing required setting '$required_key'" );
			}
		}
		$this->settings = array_merge( $this->settings, $settings, $raw_settings );
	}

	/**
	 * Get or instanciate Airtable API client
	 */
	protected function get_api_client() {
		if ( null === $this->api_client ) {
			$this->api_client = new Airtable_Sync_Airtable_Api_Client( $this->settings['app_id'], $this->settings['api_key'] );
		}
		return $this->api_client;
	}

	/**
	 * Init cron events
	 */
	protected function schedule_cron_event() {
		if ( $this->get_active() && $this->get_scheduled_sync_enabled() && $this->get_scheduled_sync_recurrence() ) {
			add_action( $this->get_schedule_slug(), array( $this, 'cron' ) );
			if ( false === $this->get_next_scheduled_sync() ) {
				wp_schedule_event( time() + HOUR_IN_SECONDS, $this->get_scheduled_sync_recurrence(), $this->get_schedule_slug() );
			}
		} else {
			if ( $this->get_next_scheduled_sync() ) {
				wp_clear_scheduled_hook( $this->get_schedule_slug() );
			}
		}
	}

	/**
	 * Get cron schedule slug
	 */
	protected function get_schedule_slug() {
		return 'airtable_sync_importer_' . $this->get_id();
	}

	/**
	 * ID getter
	 */
	public function get_id() {
		return $this->settings['id'];
	}

	/**
	 * Slug getter
	 */
	public function get_slug() {
		return $this->settings['slug'];
	}

	/**
	 * Title getter
	 */
	public function get_title() {
		return $this->settings['title'];
	}

	/**
	 * Active getter
	 */
	public function get_active() {
		return $this->settings['active'] ?? false;
	}
	/**
	 * Get Sync strategy
	 */
	public function get_sync_strategy() {
		return $this->settings['sync_strategy'] ?? false;
	}

	/**
	 * Scheduled Sync enabled getter
	 */
	public function get_scheduled_sync_enabled() {
		return $this->settings['scheduled_sync']['enabled'] ?? false;
	}

	/**
	 * Scheduled Sync recurrence getter
	 */
	public function get_scheduled_sync_recurrence() {
		return $this->settings['scheduled_sync']['recurrence'] ?? false;
	}

	/**
	 * Scheduled Sync next getter
	 */
	public function get_next_scheduled_sync() {
		return wp_next_scheduled( $this->get_schedule_slug() );
	}

	/**
	 * Lock process to avoid concurrent runs
	 */
	public function lock_process() {
		$this->lock_file = fopen( trailingslashit( wp_upload_dir()['basedir'] ) . $this->get_schedule_slug() . '.pid', 'c' );
		$got_lock        = flock( $this->lock_file, LOCK_EX | LOCK_NB );

		if ( $got_lock ) {
			ftruncate( $this->lock_file, 0 );
			fwrite( $this->lock_file, getmypid() . "\n" );
		}
		return $got_lock;
	}

	/**
	 * Unlock process
	 */
	public function unlock_process() {
		ftruncate( $this->lock_file, 0 );
		flock( $this->lock_file, LOCK_UN );
	}

	/**
	 * Cron action
	 */
	public function cron() {
		$this->run();
	}

	/**
	 * Run importer
	 */
	public function run() {
		$this->log( sprintf( 'Starting importer...' ) );

		$offset   = null;
		$post_ids = array();

		try {
			if ( ! $this->lock_process() ) {
				throw new Exception( 'Another instance is already running; terminating.' );
			}

			// Loop through all pages
			do {
				$return   = $this->get_records( $offset );
				$offset   = $return['offset'];
				$post_ids = array_unique( array_merge( $post_ids, $return['post_ids'] ) );
			} while ( ! empty( $offset ) );

			// Delete removed posts
			if ( 'add_update_delete' === $this->get_sync_strategy() ) {
				$this->delete_removed_posts( $post_ids );
			}

			// Save successful update data
			update_post_meta( $this->settings['id'], 'last_updated', date( 'Y-m-d H:i:s' ) );
			update_post_meta( $this->settings['id'], 'status', 'success' );
			return true;
		} catch ( Exception $e ) {
			update_post_meta( $this->settings['id'], 'last_error', $e->getMessage() );
			update_post_meta( $this->settings['id'], 'status', 'error' );
			$this->log( $e->getMessage() );
			return new WP_Error( 'airtable-sync-run-error', $e->getMessage() );
		}
	}

	/**
	 * Get AT records from API
	 */
	public function get_records( $offset = null ) {
		$data = $this->get_api_client()->list( $this->settings['table'], array( 'offset' => $offset ) );
		// Loop through all records
		$post_ids         = array();
		$updated_post_ids = array();

		foreach ( $data->records as $record ) {
			$this->log( sprintf( 'Record ID %s', $record->id ) );
			// Check if we have existing post for this record
			$post_id = $this->get_object_id_from_record_id( $record->id, $this->settings['post_type'] );
			if ( $post_id ) {
				$this->log( sprintf( '- Found matching post, ID %s', $post_id ) );
				$post_ids[] = $post_id;
				// Check if we must update it
				if ( 'add' !== $this->get_sync_strategy() && $this->needs_update( $post_id, $record ) ) {
					$post_id = $this->import_record( $record, $post_id );
					if ( ! empty( $post_id ) && ! is_wp_error( $post_id ) ) {
						$updated_post_ids[] = $post_id;
					}
				} else {
					$this->log( sprintf( '- No update needed' ) );
				}
			} else {
				$post_id            = $this->import_record( $record );
				$post_ids[]         = $post_id;
				$updated_post_ids[] = $post_id;
			}
		}
		do_action( 'airtable_sync_import_records_after', $post_ids, $updated_post_ids, $this->settings['table'], $data );

		$offset = ! empty( $data->offset ) ? $data->offset : false;
		return compact( 'offset', 'post_ids', 'updated_post_ids' );
	}

	/**
	 * Delete other posts existing in WP but deleted in AT
	 */
	public function delete_removed_posts( $post_ids ) {
		$posts = get_posts(
			array(
				'post_type'      => $this->settings['post_type'],
				'post__not_in'   => $post_ids,
				'fields'         => 'ids',
				'posts_per_page' => -1,
				'meta_query'     => array(
					array(
						'key'     => '_airtable_sync_record_id',
						'compare' => 'EXISTS',
					),
				),
			)
		);
		foreach ( $posts as $post_id ) {
			wp_delete_post( $post_id, true );
		}
	}

	/**
	 * Import AT record
	 */
	protected function import_record( $record, $post_id = null ) {
		$this->log( sprintf( $post_id ? '- Update record %s' : '- Create record %s', $record->id ) );

		$record = apply_filters( 'airtable_sync_import_record_data', $record );

		// Convert fields to array
		$fields = json_decode( wp_json_encode( $record->fields ), true );
		// Keep mapped fields
		$airtable_keys = array_map(
			function( $mapping ) {
				return $mapping['airtable'];
			},
			$this->settings['mapping'] ?: array()
		);
		$fields        = array_filter(
			$fields,
			function( $key ) use ( $airtable_keys ) {
				return in_array( $key, $airtable_keys, true );
			},
			ARRAY_FILTER_USE_KEY
		);

		$fields = apply_filters( 'airtable_sync_import_record_fields', $fields, $this );

		$post_data = array(
			'post_type'   => $this->settings['post_type'],
			'post_author' => $this->settings['post_author'],
			'post_status' => $this->settings['post_status'],
			'post_title'  => 'Airtable Imported Content',
		);

		$post_metas = array(
			'_airtable_sync_record_id' => $record->id,
			'_airtable_sync_hash'      => $this->generate_hash( $record ),
			'_airtable_updated_at'     => date( 'Y-m-d H:i:s' ),
		);

		$post_data = apply_filters( 'airtable_sync_import_post_data', $post_data, $this->settings, $fields, $record, $post_id );

		// Insert or update post
		if ( $post_id ) {
			wp_update_post( array_merge( array( 'ID' => $post_id ), $post_data ) );
		} else {
			$post_id = wp_insert_post( $post_data );
		}

		// Handle metas
		foreach ( $post_metas as $meta_key => $meta_value ) {
			update_post_meta( $post_id, $meta_key, $meta_value );
		}

		do_action( 'airtable_sync_import_record_after', $this, $fields, $record, $post_id );

		// Force wp_insert_post retrigger after metas
		do_action( 'wp_insert_post', $post_id, get_post( $post_id ), true );

		return $post_id;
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
		// Remove cs & ts query strings from urls in AT record
		$record_json = preg_replace( '/cs=[^"]+/i', '', wp_json_encode( $record ) );
		$record_json = preg_replace( '/ts=[^"]+/i', '', $record_json );
		return md5( $record_json . wp_json_encode( $this->settings ) );
	}

	/**
	 * Log message to file and WPCLI output
	 */
	public function log( $message, $level = 'log' ) {
		if ( ! is_dir( AIRTABLE_SYNC_LOGDIR ) ) {
			wp_mkdir_p( AIRTABLE_SYNC_LOGDIR );
		}
		$file = fopen( AIRTABLE_SYNC_LOGDIR . '/' . $this->get_slug() . '-' . date( 'Y-m-d' ) . '-' . md5( getmypid() ) . '.log', 'a' );
		if ( ! is_string( $message ) ) {
			$message = var_export( $message, true );
		}
		fwrite( $file, "\n" . date( 'Y-m-d H:i:s' ) . ' ' . $level . ' :: ' . $message );
		fclose( $file );

		if ( class_exists( 'WP_CLI' ) ) {
			$method = method_exists( 'WP_CLI', $level ) ? $level : 'log';
			WP_CLI::$method( $message );
		}
	}
}
