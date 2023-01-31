<?php

namespace Air_WP_Sync_Free;

use Exception;

/**
 * Air_WP_Sync_Metabox_Import_Infos
 */
class Air_WP_Sync_Metabox_Import_Infos {
	/** @var array List of available importers */
	protected $importers = array();

	/**
	 * Constructor
	 */
	public function __construct( $importers ) {
		$this->importers = $importers;

		add_action( 'add_meta_boxes', array( $this, 'add_meta_box' ) );
		add_action( 'wp_ajax_air_wp_sync_trigger_update', array( $this, 'trigger_update' ) );
	}

	/**
	 * Add metabox
	 */
	public function add_meta_box() {
		add_meta_box(
			'airwpsync-import-infos',
			__( 'Actions', 'air-wp-sync' ),
			array( $this, 'display' ),
			'airwpsync-connection',
			'side'
		);
	}

	/**
	 * Output metabox HTML
	 */
	public function display( $post ) {
		$importer = Air_WP_Sync_Helpers::get_importer_by_id( $this->importers, $post->ID );
		include_once AIR_WP_SYNC_PRO_PLUGIN_DIR . 'views/metabox-import-infos.php';
	}

	/**
	 * Manual sync AJAX function
	 */
	public function trigger_update() {
		// Nonce check
		check_ajax_referer( 'air-wp-sync-trigger-update', 'nonce' );

		$importer_id = (int) $_POST['importer'] ?? 0;

		try {
			$importer = Air_WP_Sync_Helpers::get_importer_by_id( $this->importers, $importer_id );
			if ( ! $importer ) {
				throw new Exception( 'No connection found.' );
			}

			$result = $importer->run();
			if ( is_wp_error( $result ) ) {
				throw new Exception( $result->get_error_message() );
			}
			wp_send_json_success(
				array(
					'infosHtml' => $this->get_stats_html( $importer_id ),
					'feedback'  => __( 'Finished!', 'air-wp-sync' ),
				)
			);
		} catch ( Exception $e ) {
			wp_send_json_error(
				array(
					'infosHtml' => $this->get_stats_html( $importer_id, $e->getMessage() ),
					'feedback'  => __( 'Finished with errors.', 'air-wp-sync' ),
				)
			);
		}
	}

	/**
	 * Get importer statistics html
	 */
	protected function get_stats_html( $importer_id, $last_error = null ) {
		ob_start();
		$status       = $importer_id ? get_post_meta( $importer_id, 'status', true ) : '';
		$last_updated = $importer_id ? get_post_meta( $importer_id, 'last_updated', true ) : '';
		$next_sync    = $importer_id ? wp_next_scheduled( 'air_wp_sync_importer_' . $importer_id ) : '';
		$last_error   = $last_error ? $last_error : ( $importer_id ? get_post_meta( $importer_id, 'last_error', true ) : '' );
		include AIR_WP_SYNC_PRO_PLUGIN_DIR . 'views/metabox-side/infos.php';
		return ob_get_clean();
	}
}
