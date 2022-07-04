<?php

/**
 * Admin Page class
 */
class Airtable_Sync_Admin_Page {
	/** @var array List of available importers */
	protected $importers = array();

	protected $doing_importer_save = false;

	/**
	 * Constructor
	 */
	public function __construct( $importers ) {
		$this->importers = $importers;

		add_action( 'admin_menu', array( $this, 'add_menu' ), 100 );
		add_filter( 'plugin_action_links_' . AIRTABLE_SYNC_BASENAME, array( $this, 'plugin_action_links' ) );
		add_filter( 'manage_atsync-importer_posts_columns', array( $this, 'admin_table_columns' ), 10, 1 );
		add_action( 'manage_atsync-importer_posts_custom_column', array( $this, 'admin_table_columns_html' ), 10, 2 );
		add_action( 'add_meta_boxes', array( $this, 'add_meta_boxes' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'register_styles_scripts' ) );
		add_action( 'in_admin_header', array( $this, 'in_admin_header' ) );
		add_action( 'edit_form_top', array( $this, 'add_header' ) );
		add_action( 'dbx_post_sidebar', array( $this, 'add_footer' ) );
		add_action( 'save_post', array( $this, 'save_post' ), 10, 2 );
		add_action( 'wp_ajax_airtable_sync_trigger_update', array( $this, 'trigger_update' ) );
		add_filter( 'post_updated_messages', array( $this, 'post_updated_messages' ) );
	}

	/**
	 * Display plugin header
	 */
	public function in_admin_header() {
		$screen = get_current_screen();
		if ( 'atsync-importer' === $screen->post_type ) {
			include_once AIRTABLE_SYNC_PLUGIN_DIR . 'views/header.php';
		}
	}

	/**
	 * Output wrapper opening for alpinejs x-data
	 */
	public function add_header( $post ) {
		if ( 'atsync-importer' === get_post_type() ) {
			$json = json_encode( Airtable_Sync_Helpers::get_import_settings( $post ) );
			echo '<script>window.atSyncImporterData = ' . $json . ';</script>';
			echo '<div id="atsync-alpine-container" x-data="airtableSyncSettingsHandler">';
			echo '<div id="atsync-validation-notice" class="notice notice-error" style="display:none"><p><strong>' . __( 'Error:', 'at-sync' ) . '</strong> ' . __( 'Some required fields are missing.', 'at-sync' ) . '</p></div>';
		}
	}

	/**
	 * Output wrapper closing for alpinejs x-data
	 */
	public function add_footer() {
		if ( 'atsync-importer' === get_post_type() ) {
			echo '</div>';
		}
	}

	/**
	 * Add menu
	 */
	public function add_menu() {
		add_menu_page(
			__( 'Airtable Sync', 'airtable-sync' ),
			__( 'Airtable Sync', 'airtable-sync' ),
			apply_filters( 'airtable_sync_manage_options_capability', 'manage_options' ),
			'edit.php?post_type=atsync-importer',
			false,
			'data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgeG1sbnM6eGxpbms9Imh0dHA6Ly93d3cudzMub3JnLzE5OTkveGxpbmsiIHZpZXdCb3g9IjAgMCA0MyAzNiIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CiAgICA8cGF0aCBkPSJNMTksMC40TDMuMSw3Yy0wLjksMC40LTAuOSwxLjYsMCwyTDE5LDE1LjNjMS40LDAuNiwzLDAuNiw0LjMsMEwzOS4zLDljMC45LTAuNCwwLjktMS42LDAtMkwyMy41LDAuNCBDMjItMC4xLDIwLjQtMC4xLDE5LDAuNCAiIGZpbGw9ImN1cnJlbnRDb2xvciIvPgogICAgPHBhdGggZD0iTTIyLjYsMTguN3YxNS43YzAsMC43LDAuOCwxLjMsMS41LDFsMTcuNy02LjkgYzAuNC0wLjIsMC43LTAuNiwwLjctMVYxMS44YzAtMC43LTAuOC0xLjMtMS41LTFsLTE3LjcsNi45QzIyLjksMTcuOSwyMi42LDE4LjMsMjIuNiwxOC43IiBmaWxsPSJjdXJyZW50Q29sb3IiLz4KICAgIDxwYXRoIGQ9Ik0xOC41LDE5LjVsLTUuMywyLjVsLTAuNSwwLjNMMS42LDI3LjYgQzAuOSwyOCwwLDI3LjUsMCwyNi43VjExLjljMC0wLjMsMC4xLTAuNSwwLjMtMC43QzAuNCwxMS4xLDAuNSwxMSwwLjYsMTFjMC4zLTAuMiwwLjYtMC4yLDEtMC4xbDE2LjgsNi43IEMxOS4zLDE3LjksMTkuMywxOS4xLDE4LjUsMTkuNSIgZmlsbD0iY3VycmVudENvbG9yIi8+Cjwvc3ZnPg=='
		);
		add_submenu_page(
			'edit.php?post_type=atsync-importer',
			__( 'All Connections', 'airtable-sync' ),
			__( 'All Connections', 'airtable-sync' ),
			apply_filters( 'airtable_sync_manage_options_capability', 'manage_options' ),
			'edit.php?post_type=atsync-importer'
		);
		add_submenu_page(
			'edit.php?post_type=atsync-importer',
			__( 'Add New', 'airtable-sync' ),
			__( 'Add New', 'airtable-sync' ),
			apply_filters( 'airtable_sync_manage_options_capability', 'manage_options' ),
			'post-new.php?post_type=atsync-importer'
		);
	}

	/**
	 * Show action links on the plugin screen
	 */
	public function plugin_action_links( $links ) {
		return array_merge(
			$links,
			array(
				'settings' => '<a href="' . admin_url( 'edit.php?post_type=atsync-importer' ) . '">' . esc_html__( 'Settings', 'airtable-sync' ) . '</a>',
			)
		);
	}

	/**
	 * Customizes the admin table columns.
	 */
	public function admin_table_columns( $_columns ) {
		$columns = array(
			'cb'            => $_columns['cb'],
			'title'         => $_columns['title'],
			'modified-date' => __( 'Last Modified Date', 'airtable-sync' ),
			'status'        => __( 'Status', 'airtable-sync' ),
			'post-type'     => __( 'Post Type', 'airtable-sync' ),
			'sync-date'     => __( 'Last Synced Date', 'airtable-sync' ),
			'autosync'      => __( 'Auto Sync', 'airtable-sync' ),
		);
		return $columns;
	}

	/**
	 * Renders the admin table column HTML
	 *
	 * @param   string $column_name The name of the column to display.
	 * @param   int    $post_id The current post ID.
	 * @return  void
	 */
	public function admin_table_columns_html( $column_name, $post_id ) {
		$post     = get_post( $post_id );
		$settings = Airtable_Sync_Helpers::get_import_settings( $post );
		switch ( $column_name ) {
			case 'post-type':
				$post_type        = $settings['post_type'] ?? '';
				$post_type_object = get_post_type_object( $post_type );
				if ( $post_type_object ) {
					echo '<span class="dashicons ' . esc_attr( $post_type_object->menu_icon ) . '"></span> ';
					echo esc_html( $post_type_object->labels->name );
				}
				break;
			case 'status':
				$status = $settings['active'] ?? '';
				echo '<span class="pill-status pill-' . esc_attr( $status ? 'active' : 'inactive' ) . '">' .
						esc_html( $status ? __( 'Active', 'airtables-sync' ) : __( 'Inactive', 'airtables-sync' ) ) .
						'</span>';
				break;
			case 'autosync':
				$autosync = $settings['scheduled_sync']['enabled'] ?? false;
				if ( $autosync ) {
					echo __( 'Enabled', 'airtables-sync' );
					$recurrence = $settings['scheduled_sync']['recurrence'] ?? false;
					if ( $recurrence ) {
						$schedules = wp_get_schedules();
						foreach ( $schedules as $slug => $schedule ) {
							if ( $slug === $recurrence ) {
								echo esc_html( ' (' . $schedule['display'] . ')' );
							}
						}
					}
				} else {
					echo __( 'Disabled', 'airtables-sync' );
				}
				break;
			case 'sync-date':
				$last_updated = get_post_meta( $post_id, 'last_updated', true );
				echo esc_html( $last_updated ? Airtable_Sync_Helpers::get_formatted_date_time( $last_updated ) : '--' );
				break;
			case 'modified-date':
				$last_modified = $post->post_modified_gmt;
				echo esc_html( $last_modified ? Airtable_Sync_Helpers::get_formatted_date_time( $last_modified ) : '--' );
				break;
		}
	}

	/**
	 * Add metaboxes for importer post type
	 */
	public function add_meta_boxes() {
		// Settings
		add_meta_box(
			'airtable-sync-global-settings',
			__( 'Global Airtable Settings', 'airtable-sync' ),
			array( $this, 'display_global_settings_metabox' ),
			'atsync-importer',
			'normal',
			'high'
		);
		// Post Settings
		add_meta_box(
			'airtable-sync-post-settings',
			__( 'Import As...', 'airtable-sync' ),
			array( $this, 'display_post_settings_metabox' ),
			'atsync-importer',
			'normal',
			'high'
		);
		// Mapping
		$tooltip_html = '<span class="atsync-tooltip" aria-label="' . esc_attr__( 'Add all the Airtable fields you want to synchronize and then select the corresponding data types where they will be imported into your article. Make sure the column names are entered identically to your database', 'airtable-sync' ) . '">?</span>';
		add_meta_box(
			'airtable-sync-mapping',
			__( 'Field Mapping', 'airtable-sync' ) . $tooltip_html,
			array( $this, 'display_mapping_metabox' ),
			'atsync-importer',
			'normal',
			'high'
		);
		// Import Infos
		add_meta_box(
			'airtable-sync-infos',
			__( 'Actions', 'airtable-sync' ),
			array( $this, 'display_side_metabox' ),
			'atsync-importer',
			'side'
		);
		// Scheduled Sync
		add_meta_box(
			'airtable-sync-scheduled-sync',
			__( 'Scheduled Synchronization', 'airtable-sync' ),
			array( $this, 'display_scheduled_sync' ),
			'atsync-importer',
			'normal'
		);
	}

	/**
	 * Output global settings metabox HTML
	 */
	public function display_global_settings_metabox( $post ) {
		include_once AIRTABLE_SYNC_PLUGIN_DIR . 'views/metabox-global-settings.php';
	}

	/**
	 * Output mapping metabox HTML
	 */
	public function display_mapping_metabox( $post ) {
		$wp_fields = apply_filters( 'airtable_sync_wp_fields', array() );
		include_once AIRTABLE_SYNC_PLUGIN_DIR . 'views/metabox-mapping.php';
	}

	/**
	 * Output post settings metabox HTML
	 */
	public function display_post_settings_metabox( $post ) {
		$post_types      = $this->get_post_types();
		$post_stati      = $this->get_post_stati();
		$post_authors    = $this->get_post_authors();
		$sync_strategies = $this->get_sync_strategies();
		include_once AIRTABLE_SYNC_PLUGIN_DIR . 'views/metabox-post-settings.php';
	}

	/**
	 * Output side metabox HTML
	 */
	public function display_side_metabox( $post ) {
		$raw_settings          = Airtable_Sync_Helpers::get_import_settings( $post );
		$import_button_enabled = get_post_status( $post->ID ) === 'publish' && ! empty( $raw_settings['active'] );
		include_once AIRTABLE_SYNC_PLUGIN_DIR . 'views/metabox-side.php';
	}

	/**
	 * Output scheduled sync metabox HTML
	 */
	public function display_scheduled_sync( $post ) {
		$schedules = $this->get_schedules();
		include_once AIRTABLE_SYNC_PLUGIN_DIR . 'views/metabox-scheduled-sync.php';
	}

	/**
	 * Register admin styles and scripts
	 */
	public function register_styles_scripts() {
		wp_enqueue_style( 'airtable-sync-admin', plugins_url( 'assets/css/admin-page.css', __DIR__ ), false, AIRTABLE_SYNC_VERSION );

		$screen = get_current_screen();
		if ( is_object( $screen ) && 'atsync-importer' == $screen->id ) {
			wp_enqueue_script( 'airtable-sync-alpine', plugins_url( 'assets/js/alpinejs@3.10.2.min.js', __DIR__ ), false, AIRTABLE_SYNC_VERSION, false );
			wp_enqueue_script( 'airtable-sync-admin', plugins_url( 'assets/js/admin-page.js', __DIR__ ), array( 'airtable-sync-alpine' ), AIRTABLE_SYNC_VERSION, false );
		}
	}

	/**
	 * Save post
	 */
	public function save_post( $post_id, $post ) {
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || $post->post_type !== 'atsync-importer' || wp_is_post_revision( $post_id ) || $this->doing_importer_save ) {
			return $post_id;
		}

		$this->doing_importer_save = true;

		$old_settings = Airtable_Sync_Helpers::get_import_settings( $post );
		$new_settings = json_decode( stripslashes( $_POST['content'] ), true );

		// Limit active importers
		if ( isset( $new_settings['active'] ) && $new_settings['active'] === true ) {
			$importer_posts        = get_posts(
				array(
					'post_type'      => 'atsync-importer',
					'post_status'    => array( 'publish' ),
					'posts_per_page' => -1,
				)
			);
			$active_importer_count = 1;
			foreach ( $importer_posts as $importer_post ) {
				if ( $importer_post->ID !== $post_id ) {
					$settings = Airtable_Sync_Helpers::get_import_settings( $importer_post );
					if ( isset( $settings['active'] ) && $settings['active'] === true ) {
						if ( $active_importer_count >= 2 ) {
							$settings['active'] = false;
							Airtable_Sync_Helpers::set_import_settings( $importer_post->ID, $settings );
						}
						$active_importer_count++;
					}
				}
			}
		}

		// Clear schedule
		wp_clear_scheduled_hook( 'airtable_sync_importer_' . $post->ID );
		$this->doing_importer_save = false;
	}

	/**
	 * Add back link to message when connection is updated.
	 */
	public function post_updated_messages( $messages ) {
		$back_link_html       = sprintf(
			' <a href="%1$s">%2$s</a>',
			esc_url( admin_url( 'edit.php?post_type=atsync-importer' ) ),
			__( 'Back to list' )
		);
		$messages['post'][1] .= $back_link_html;
		return $messages;
	}

	/**
	 * Manual sync AJAX function
	 */
	public function trigger_update() {
		// AJAX check
		if ( ( empty( $_SERVER['HTTP_X_REQUESTED_WITH'] ) && strtolower( $_SERVER['HTTP_X_REQUESTED_WITH'] ) === 'xmlhttprequest' ) ) {
			wp_die();
		}
		// Nonce check
		check_ajax_referer( 'airtable-sync-trigger-update', 'nonce' );

		$importer_id = (int) $_POST['importer'] ?? 0;
		$nonce       = wp_create_nonce( 'airtable-sync-trigger-update' );

		try {
			$importer = $this->get_importer_by_id( $importer_id );
			if ( ! $importer ) {
				throw new Exception( 'No connection found.' );
			}

			$result = $importer->run();
			if ( is_wp_error( $result ) ) {
				throw new Exception( $result->get_error_message() );
			}
			wp_send_json_success(
				array(
					'nonce'     => $nonce,
					'infosHtml' => $this->get_stats_html( $importer->get_id() ),
					'feedback'  => __( 'Finished!', 'airtable-sync' ),
				)
			);
		} catch ( Exception $e ) {
			wp_send_json_error(
				array(
					'nonce'     => $nonce,
					'infosHtml' => $this->get_stats_html( $importer->get_id(), $e->getMessage() ),
					'feedback'  => __( 'Finished with errors.', 'airtable-sync' ),
				)
			);
		}
	}

	/**
	 * Get importer instance from id
	 */
	protected function get_importer_by_id( $id ) {
		return array_reduce(
			$this->importers,
			function( $result, $importer ) use ( $id ) {
				return $importer->get_id() === $id ? $importer : $result;
			},
			false
		);
	}

	/**
	 * Get importer statistics html
	 */
	protected function get_stats_html( $importer_id, $last_error = null ) {
		ob_start();
		$status       = get_post_meta( $importer_id, 'status', true );
		$last_updated = get_post_meta( $importer_id, 'last_updated', true );
		$next_sync    = wp_next_scheduled( 'airtable_sync_importer_' . $importer_id );
		$last_error   = $last_error ?: get_post_meta( $importer_id, 'last_error', true );
		include AIRTABLE_SYNC_PLUGIN_DIR . 'views/metabox-side/infos.php';
		return ob_get_clean();
	}

	/**
	 * Get available post types
	 */
	protected function get_post_types() {
		$excluded   = array( 'attachment' );
		$enabled    = array( 'page', 'post' );
		$post_types = array();

		$wp_post_types = get_post_types(
			array(
				'public' => true,
			),
			'objects'
		);

		foreach ( $wp_post_types as $wp_post_type ) {
			if ( ! in_array( $wp_post_type->name, $excluded, true ) ) {
				$post_types[] = array(
					'value'   => $wp_post_type->name,
					'label'   => $wp_post_type->labels->singular_name . ( ! in_array( $wp_post_type->name, $enabled ) ? ' ' . __( '(Pro version, coming soon)', 'airtable-sync' ) : '' ),
					'enabled' => in_array( $wp_post_type->name, $enabled ),
				);
			}
		}

		$post_types[] = array(
			'value'   => 'custom',
			'label'   => __( 'Custom Post Type (Pro version, coming soon)' ),
			'enabled' => false,
		);

		return apply_filters( 'at-sync/get_post_types', $post_types );
	}

	/**
	 * Get post stati
	 */
	protected function get_post_stati() {
		$whitelist     = array( 'publish', 'future', 'draft', 'pending', 'trash', 'private' );
		$post_stati    = array();
		$wp_post_stati = get_post_stati(
			array( 'internal' => false ),
			'objects'
		);

		foreach ( $wp_post_stati as $wp_post_status ) {
			$enabled      = in_array( $wp_post_status->name, $whitelist );
			$post_stati[] = array(
				'value'   => $wp_post_status->name,
				'label'   => $wp_post_status->label . ( ! $enabled ? ' ' . __( '(Pro version, coming soon)', 'airtable-sync' ) : '' ),
				'enabled' => $enabled,
			);
		}
		return apply_filters( 'at-sync/get_post_stati', $post_stati );
	}

	/**
	 * Get post authors
	 */
	protected function get_post_authors() {
		$authors    = array();
		$wp_authors = get_users( array( 'role__in' => array( 'administrator', 'editor', 'author', 'contributor' ) ) );
		foreach ( $wp_authors as $wp_author ) {
			$authors[] = array(
				'value'   => $wp_author->ID,
				'label'   => $wp_author->display_name,
				'enabled' => true,
			);
		}
		return apply_filters( 'at-sync/get_post_authors', $authors );
	}

	/**
	 * Get sync strategies
	 */
	protected function get_sync_strategies() {
		return array(
			'add'               => __( 'Add', 'airtable-sync' ),
			'add_update'        => __( 'Add & Update', 'airtable-sync' ),
			'add_update_delete' => __( 'Add, Update & Delete', 'airtable-sync' ),
		);
	}

	/**
	 * Get schedules
	 */
	protected function get_schedules() {
		$whitelist = array( 'hourly', 'twicedaily', 'daily', 'weekly' );
		$schedules = array();

		foreach ( wp_get_schedules() as $key => $schedule ) {
			if ( in_array( $key, $whitelist ) || strpos( $key, 'atsync_' ) === 0 ) {
				$enabled                            = $schedule['interval'] >= DAY_IN_SECONDS;
				$schedules[ $schedule['interval'] ] = array(
					'value'   => $key,
					'label'   => $schedule['display'] . ( ! $enabled ? ' ' . __( '(Pro version, coming soon)', 'airtable-sync' ) : '' ),
					'enabled' => $enabled,
				);
			}
		}
		ksort( $schedules );
		return array_reverse( $schedules );
	}
}
