<?php

/**
 * Plugin Main class
 */
class Air_WP_Sync {
	protected $importers = array();

	/**
	 * Constructor
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'init' ), 100 );
		add_filter( 'cron_schedules', array( $this, 'add_cron_schedules' ), 100 );
	}

	/**
	 * Init plugin
	 */
	public function init() {
		$this->load_textdomain();
		$this->setup();
		$this->load_importers();

		// Admin
		if ( is_admin() ) {
			new Air_WP_Sync_Admin_Page( $this->importers );
		}

		// Initalize WP_CLI only in cli mode
		if ( class_exists( 'WP_CLI' ) ) {
			WP_CLI::add_command( 'air-wp-sync', new Air_WP_Sync_CLI( $this->importers ) );
		}
	}

	/**
	 * Load translations
	 */
	public function load_textdomain() {
		load_plugin_textdomain( 'air-wp-sync', false, dirname( AIR_WP_SYNC_BASENAME ) . '/languages' );
	}

	/**
	 * Init registered modules
	 */
	protected function setup() {
		register_post_type(
			'airwpsync-connection',
			array(
				'labels'          => array(
					'name'               => __( 'Connections', 'air-wp-sync' ),
					'singular_name'      => __( 'Connection', 'air-wp-sync' ),
					'add_new'            => __( 'Add New', 'air-wp-sync' ),
					'add_new_item'       => __( 'Add New Connection', 'air-wp-sync' ),
					'edit_item'          => __( 'Edit Connection', 'air-wp-sync' ),
					'new_item'           => __( 'New Connection', 'air-wp-sync' ),
					'view_item'          => __( 'View Connection', 'air-wp-sync' ),
					'search_items'       => __( 'Search Connections', 'air-wp-sync' ),
					'not_found'          => __( 'No Connections found', 'air-wp-sync' ),
					'not_found_in_trash' => __( 'No Connections found in Trash', 'air-wp-sync' ),
				),
				'public'          => false,
				'show_ui'         => true,
				'show_in_menu'    => false,
				'_builtin'        => false,
				'capability_type' => 'post',
				'supports'        => array( 'title' ),
				'rewrite'         => false,
				'query_var'       => false,
			)
		);
	}

	public function add_cron_schedules( $schedules ) {
		return array_merge(
			$schedules,
			array(
				'airwpsync_fiveminutes'   => array(
					'interval' => 300,
					'display'  => __( 'Every 5 minutes', 'air-wp-sync' ),
				),
				'airwpsync_tenminutes'    => array(
					'interval' => 600,
					'display'  => __( 'Every 10 minutes', 'air-wp-sync' ),
				),
				'airwpsync_thirtyminutes' => array(
					'interval' => 1800,
					'display'  => __( 'Every 30 minutes', 'air-wp-sync' ),
				),
			)
		);
	}

	protected function load_importers() {
		$importer_posts = get_posts(
			array(
				'post_type'      => 'airwpsync-connection',
				'post_status'    => array( 'publish' ),
				'posts_per_page' => -1,
			)
		);

		foreach ( $importer_posts as $importer_post ) {
			$this->importers[] = new Air_WP_Sync_Importer( $importer_post );
		}
	}
}
