<?php

namespace Air_WP_Sync_Free;

/**
 * Admin Connections List
 */
class Air_WP_Sync_Admin_Connections_List {
	/**
	 * Constructor
	 */
	public function __construct() {
		add_filter( 'manage_airwpsync-connection_posts_columns', array( $this, 'admin_table_columns' ), 10, 1 );
		add_action( 'manage_airwpsync-connection_posts_custom_column', array( $this, 'admin_table_columns_html' ), 10, 2 );
		add_filter( 'post_row_actions', array( $this, 'connection_row_actions' ), 10, 2 );
	}

	/**
	 * Customizes the admin table columns.
	 */
	public function admin_table_columns( $_columns ) {
		$columns = array(
			'cb'            => $_columns['cb'],
			'title'         => $_columns['title'],
			'modified-date' => __( 'Last Modified On', 'air-wp-sync' ),
			'type'          => __( 'Importer Type', 'air-wp-sync' ),
			'sync-date'     => __( 'Last Synced On', 'air-wp-sync' ),
			'sync-trigger'  => __( 'Trigger', 'air-wp-sync' ),
		);
		return $columns;
	}

	/**
	 * Renders the admin table column HTML
	 *
	 * @param string $column_name The name of the column to display.
	 * @param int    $post_id The current post ID.
	 * @return void
	 */
	public function admin_table_columns_html( $column_name, $post_id ) {
		$importer = Air_WP_Sync_Helper::get_importer_by_id( $post_id );
		if ( ! $importer ) {
			return;
		}
		switch ( $column_name ) {
			case 'type':
				$module_slug = $importer->get_module()->get_slug();
				/* Translators: %s Importer's module name (like "Post", "User") */
				echo esc_html( sprintf( __( '%s Importer', 'air-wp-sync' ), $importer->get_module()->get_name() ) );
				do_action( 'airwpsync/connections_list_type_column', $importer );
				break;
			case 'sync-trigger':
				if ( 'manual' === $importer->config()->get( 'scheduled_sync.type' ) ) {
					esc_html_e( 'Manual only', 'air-wp-sync' );
				}
				if ( 'cron' === $importer->config()->get( 'scheduled_sync.type' ) ) {
					esc_html_e( 'Recurring', 'air-wp-sync' );
					if ( $importer->config()->get( 'scheduled_sync.recurrence' ) ) {
						$schedules = wp_get_schedules();
						foreach ( $schedules as $slug => $schedule ) {
							if ( $slug === $importer->config()->get( 'scheduled_sync.recurrence' ) ) {
								echo esc_html( ' (' . $schedule['display'] . ')' );
							}
						}
					}
				}
				break;
			case 'sync-date':
				$last_updated = get_post_meta( $post_id, 'last_updated', true );
				echo esc_html( $last_updated ? Air_WP_Sync_Helper::get_formatted_date_time( $last_updated ) : '--' );
				break;
			case 'modified-date':
				$last_modified = $importer->infos()->get( 'modified' );
				echo esc_html( $last_modified ? Air_WP_Sync_Helper::get_formatted_date_time( $last_modified ) : '--' );
				break;
		}
	}

	/**
	 * Generates row action links
	 *
	 * @param array   $actions Row actions output for post.
	 * @param WP_Post $post The current post ID.
	 * @return array
	 */
	public function connection_row_actions( $actions, $post ) {
		if ( 'airwpsync-connection' === $post->post_type ) {
			unset( $actions['inline hide-if-no-js'] );
		}
		return $actions;
	}
}
