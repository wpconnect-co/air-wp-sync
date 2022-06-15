<?php

/**
 * Plugin Main class
 */
class Airtable_Sync {
	protected $importers = array();

	/**
	 * Constructor
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'init' ), 100 );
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
			new Airtable_Sync_Admin_Page( $this->importers );
		}

		// Initalize WP_CLI only in cli mode
		if ( class_exists( 'WP_CLI' ) ) {
			WP_CLI::add_command( 'airtable-sync', new Airtable_Sync_CLI( $this->importers ) );
		}
	}

	/**
	 * Load translations
	 */
	public function load_textdomain() {
		load_plugin_textdomain( 'airtable-sync', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
	}

	/**
	 * Init registered modules
	 */
	protected function setup() {
		register_post_type(
			'atsync-importer',
			array(
				'labels'          => array(
					'name'               => __( 'Importers', 'airtable-sync' ),
					'singular_name'      => __( 'Importer', 'airtable-sync' ),
					'add_new'            => __( 'Add New', 'airtable-sync' ),
					'add_new_item'       => __( 'Add New Importer', 'airtable-sync' ),
					'edit_item'          => __( 'Edit Importer', 'airtable-sync' ),
					'new_item'           => __( 'New Importer', 'airtable-sync' ),
					'view_item'          => __( 'View Importer', 'airtable-sync' ),
					'search_items'       => __( 'Search Importers', 'airtable-sync' ),
					'not_found'          => __( 'No Importers found', 'airtable-sync' ),
					'not_found_in_trash' => __( 'No Importers found in Trash', 'airtable-sync' ),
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

	protected function load_importers() {
		$importer_posts = get_posts(
			array(
				'post_type'      => 'atsync-importer',
				'post_status'    => array( 'publish' ),
				'posts_per_page' => -1,
			)
		);

		foreach ( $importer_posts as $importer_post ) {
			$raw_settings = Airtable_Sync_Helpers::get_import_settings( $importer_post );
			if ( empty( $raw_settings['active'] ) ) {
				continue;
			}
			try {
				$importer          = new Airtable_Sync_Importer( $importer_post );
				$this->importers[] = $importer;
			} catch ( Exception $e ) {
				// TODO handle exception
				var_dump( $e->getMessage() );
			}
		}
	}
}
