<?php

namespace Air_WP_Sync_Free;

/**
 * Admin Page class
 */
class Air_WP_Sync_Admin_Page {
	/** @var Air_WP_Sync_Settings Plugin settings */
	protected $options;

	/** @var Air_WP_Sync_Licensing Licensing */
	protected $licensing;

	/** @var string Admin page slug */
	protected $page_slug = 'air-wp-sync-settings';

	/**
	 * Constructor
	 */
	public function __construct( $options, $licensing ) {
		$this->options   = $options;
		$this->licensing = $licensing;

		add_action( 'admin_menu', array( $this, 'add_menu' ), 100 );
		add_action( 'admin_enqueue_scripts', array( $this, 'register_styles_scripts' ) );
	}

	/**
	 * Add setting page in admin menu
	 */
	public function add_menu() {
		add_submenu_page(
			'edit.php?post_type=airwpsync-connection',
			__( 'Settings', 'air-wp-sync' ),
			__( 'Settings', 'air-wp-sync' ),
			apply_filters( 'airwpsync/manage_options_capability', 'manage_options' ),
			$this->page_slug,
			array( $this, 'admin_page' )
		);
	}


	/**
	 * Register admin styles and scripts
	 */
	public function register_styles_scripts() {
		$screen = get_current_screen();
		if ( is_object( $screen ) && 'air-wp-sync_page_air-wp-sync-settings' === $screen->id ) {
			wp_enqueue_script( 'air-wp-sync-settings', plugins_url( 'assets/js/settings-page.js', AIR_WP_SYNC_PRO_PLUGIN_FILE ), array( 'jquery-ui-tooltip' ), AIR_WP_SYNC_PRO_VERSION, false );
		}
	}


	/**
	 * Render admin page
	 */
	public function admin_page() {
		if ( isset( $_POST['air-wp-sync-license-activate'] ) ) {
			$this->activate_license();
		}
		if ( isset( $_POST['air-wp-sync-license-deactivate'] ) ) {
			$this->deactivate_license();
		}
		if ( isset( $_POST['air-wp-sync-settings-update'] ) ) {
			$this->update_settings();
		}

		$license_key    = $this->options->get( 'license_key' );
		$license_status = $this->options->get( 'license_status' );
		include_once AIR_WP_SYNC_PRO_PLUGIN_DIR . 'views/settings-page.php';
	}

	/**
	 * Activate License
	 */
	protected function activate_license() {
		if ( ! check_admin_referer( 'air-wp-sync-settings-form' ) ) {
			return;
		}

		$license_key = isset( $_POST['license_key'] ) ? sanitize_text_field( $_POST['license_key'] ) : '';
		$result      = $this->licensing->activate( $license_key );

		if ( is_wp_error( $result ) ) {
			$this->display_message( $result->get_error_message(), 'error' );
		} else {
			$this->options->set( 'license_status', $result );
			$this->options->set( 'license_key', $license_key );
			$this->options->save();
			$this->display_message( __( 'License successfully activated!', 'air-wp-sync' ), 'success' );
		}
	}

	/**
	 * Deactivate License
	 */
	protected function deactivate_license() {
		if ( ! check_admin_referer( 'air-wp-sync-settings-form' ) ) {
			return;
		}

		$license_key = $this->options->get( 'license_key' );
		$result      = $this->licensing->deactivate( $license_key );

		if ( is_wp_error( $result ) ) {
			$this->display_message( $result->get_error_message(), 'error' );
		} else {
			$this->options->delete( 'license_status' );
			$this->options->save();
			$this->display_message( __( 'License successfully deactivated.', 'air-wp-sync' ), 'success' );
		}
	}

	/**
	 * Update settings based on form submission
	 */
	protected function update_settings() {
		if ( ! check_admin_referer( 'air-wp-sync-settings-form' ) ) {
			return;
		}

		$old_license_key = $this->options->get( 'license_key' );
		$new_license_key = isset( $_POST['license_key'] ) ? sanitize_text_field( $_POST['license_key'] ) : '';

		if ( $old_license_key !== $new_license_key ) {
			$this->options->set( 'license_key', $new_license_key );
			$this->options->delete( 'license_status' );
		}

		// Save options
		$this->options->save();
		$this->display_message( __( 'Settings saved!', 'air-wp-sync' ), 'success' );
	}

	/**
	 * Display a WP notice
	 */
	protected function display_message( $message, $type = 'info' ) {
		echo '<div class="notice notice-' . esc_attr( $type ) . '"><p>' . esc_html( $message ) . '</p></div>';
	}
}
