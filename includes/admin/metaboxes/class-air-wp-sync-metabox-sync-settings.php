<?php

namespace Air_WP_Sync_Free;

/**
 * Air_WP_Sync_Metabox_Sync_Settings
 */
class Air_WP_Sync_Metabox_Sync_Settings {
	/**
	 * Constructor
	 */
	public function __construct() {
		add_action( 'add_meta_boxes', array( $this, 'add_meta_box' ) );
	}

	/**
	 * Add metabox
	 */
	public function add_meta_box() {
		add_meta_box(
			'airwpsync-sync-settings',
			__( 'Sync Settings', 'air-wp-sync' ),
			array( $this, 'display' ),
			'airwpsync-connection',
			'normal'
		);
	}

	/**
	 * Output metabox HTML
	 */
	public function display( $post ) {
		$sync_strategies = $this->get_sync_strategies();
		$schedules       = $this->get_schedules();
		include_once AIR_WP_SYNC_PLUGIN_DIR . 'views/metabox-sync.php';
	}

	/**
	 * Get sync strategies
	 */
	protected function get_sync_strategies() {
		return array(
			'add_update_delete' => __( 'Add, Update & Delete', 'air-wp-sync' ),
			'add_update'        => __( 'Add & Update', 'air-wp-sync' ),
			'add'               => __( 'Add', 'air-wp-sync' ),
		);
	}

	/**
	 * Get schedules
	 */
	protected function get_schedules() {
		$whitelist = array( 'hourly', 'twicedaily', 'daily', 'weekly' );
		$schedules = array();

		$wp_schedules = array_filter(
			wp_get_schedules(),
			function ( $schedule ) {
				return isset( $schedule['interval'] ) && $schedule['interval'] >= 1800;
			}
		);

		foreach ( $wp_schedules as $key => $schedule ) {
			if ( in_array( $key, $whitelist, true ) || strpos( $key, 'airwpsync_' ) === 0 ) {
				$schedules[ $schedule['interval'] ] = array(
					'value'   => $key,
					'label'   => $schedule['display'],
					'enabled' => true,
				);
			}
		}
		ksort( $schedules );

		return array_reverse( $schedules );
	}
}
