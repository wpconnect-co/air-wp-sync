<?php

namespace Air_WP_Sync_Free;

/**
 * Air_WP_Sync_Metabox_Post_Settings
 */
class Air_WP_Sync_Metabox_Post_Settings {
	/** @var array List of available importers */
	protected $importers = array();

	/**
	 * Constructor
	 */
	public function __construct( $importers ) {
		$this->importers = $importers;

		add_action( 'add_meta_boxes', array( $this, 'add_meta_box' ) );
	}

	/**
	 * Add metabox
	 */
	public function add_meta_box() {
		add_meta_box(
			'airwpsync-post-settings',
			__( 'Import As...', 'air-wp-sync' ),
			array( $this, 'display' ),
			'airwpsync-connection',
			'normal',
			'high'
		);
	}

	/**
	 * Output metabox HTML
	 */
	public function display( $post ) {
		$importer     = Air_WP_Sync_Helpers::get_importer_by_id( $this->importers, $post->ID );
		$post_types   = array_filter(
			Air_WP_Sync_Helpers::get_post_types(),
			function( $post_type ) use ( $importer ) {
				return ! $importer || ( $importer->config()->get( 'post_type' ) !== 'custom' || $importer->config()->get( 'post_type_name' ) !== $post_type['value'] );
			}
		);
		$post_stati   = Air_WP_Sync_Helpers::get_post_stati();
		$post_authors = Air_WP_Sync_Helpers::get_post_authors();
		include_once AIR_WP_SYNC_PRO_PLUGIN_DIR . 'views/metabox-post-settings.php';
	}
}
