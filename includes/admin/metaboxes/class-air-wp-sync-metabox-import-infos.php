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
		add_action( 'wp_ajax_air_wp_sync_get_progress', array( $this, 'get_progress' ) );
		add_action( 'wp_ajax_air_wp_sync_cancel_import', array( $this, 'cancel_import' ) );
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
		$importer            = Air_WP_Sync_Helpers::get_importer_by_id( $this->importers, $post->ID );
		$importer_id         = $importer ? $importer->infos()->get( 'id' ) : 0;
		$importer_is_running = $importer && $importer->get_run_id();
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
			// Get Airtable records and add theme to queue
			$result = $importer->run();
			if ( is_wp_error( $result ) ) {
				throw new Exception( $result->get_error_message() );
			}

			// Unlock Action Scheduler, force queue to start now
			delete_option( 'action_scheduler_lock_async-request-runner' );

			wp_send_json_success(
				array(
					'feedback' => __( 'In progress...', 'air-wp-sync' ),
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
	 * Get sync progress
	 */
	public function get_progress() {
		// Nonce check
		check_ajax_referer( 'air-wp-sync-trigger-update', 'nonce' );

		$importer_id = (int) $_POST['importer'] ?? 0;

		try {
			$importer = Air_WP_Sync_Helpers::get_importer_by_id( $this->importers, $importer_id );
			if ( ! $importer ) {
				throw new Exception( 'No connection found.' );
			}

			if ( $importer->get_run_id() ) {
				// Get actions in current run
				$actions = as_get_scheduled_actions(
					array(
						'hook'                  => 'airwpsync_process_records',
						'partial_args_matching' => 'like',
						'args'                  => array(
							'importer_id' => $importer_id,
							'run_id'      => $importer->get_run_id(),
						),
						'per_page'              => -1,
					)
				);

				$finished_actions = array_filter(
					$actions,
					function( $action ) {
						return $action->is_finished();
					}
				);

				// Shouldnt happen but make sure we went through end_run() if no actions left
				if ( count( $finished_actions ) === count( $actions ) ) {
					$importer->delete_removed_posts();
					$importer->end_run( 'success' );
				}
			}

			if ( ! $importer->get_run_id() ) {
				wp_send_json_success(
					array(
						'infosHtml' => $this->get_stats_html( $importer_id ),
						'feedback'  => __( 'Finished!', 'air-wp-sync' ),
					)
				);
			} else {
				$progress_percent = count( $finished_actions ) / count( $actions );
				$progress         = number_format( $progress_percent * 100 ) . '%';

				wp_send_json_success(
					array(
						'feedback' => sprintf( __( 'In progress... %s', 'air-wp-sync' ), $progress ),
					)
				);
			}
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
	 * Cancel import
	 */
	public function cancel_import() {
		// Nonce check
		check_ajax_referer( 'air-wp-sync-trigger-update', 'nonce' );

		$importer_id = (int) $_POST['importer'] ?? 0;

		try {
			$importer = Air_WP_Sync_Helpers::get_importer_by_id( $this->importers, $importer_id );
			if ( ! $importer ) {
				throw new Exception( 'No connection found.' );
			}

			$importer->end_run( 'cancel' );

			wp_send_json_success(
				array(
					'infosHtml' => $this->get_stats_html( $importer_id ),
					'feedback'  => __( 'Canceled.', 'air-wp-sync' ),
				)
			);
		} catch ( Exception $e ) {
			wp_send_json_error(
				array(
					'infosHtml' => $this->get_stats_html( $importer_id, $e->getMessage() ),
					'feedback'  => __( 'Could not cancel import.', 'air-wp-sync' ),
				)
			);
		}
	}

	/**
	 * Get importer statistics html
	 */
	protected function get_stats_html( $importer_id, $forced_error = null ) {
		ob_start();
		$status       = $forced_error ? 'error' : ( $importer_id ? get_post_meta( $importer_id, 'status', true ) : '' );
		$last_updated = $importer_id ? get_post_meta( $importer_id, 'last_updated', true ) : '';
		$next_sync    = $importer_id ? wp_next_scheduled( 'air_wp_sync_importer_' . $importer_id ) : '';
		$last_error   = $forced_error ? $forced_error : ( $importer_id ? get_post_meta( $importer_id, 'last_error', true ) : '' );

		$status_class = '';
		if ( 'success' === $status ) {
			$status_class = 'dashicons-before dashicons-yes-alt';
		} elseif ( 'error' === $status ) {
			$status_class = 'dashicons-before dashicons-dismiss';
		} elseif ( 'cancel' === $status ) {
			$status_class = 'dashicons-before dashicons-warning';
		}
		include AIR_WP_SYNC_PRO_PLUGIN_DIR . 'views/metabox-side/infos.php';
		return ob_get_clean();
	}
}
