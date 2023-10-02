<?php

namespace Air_WP_Sync_Free;

/**
 * Plugin Settings class
 */
class Air_WP_Sync_Options extends Air_WP_Sync_Abstract_Settings {
	/** @var string WP option slug */
	protected $option_slug = 'air_wp_sync_options';

	/**
	 * Constructor
	 */
	public function __construct() {
		parent::__construct( $this->load_options() );
	}

	/**
	 * Save settings to DB
	 */
	public function save() {
		update_option( $this->option_slug, $this->settings );
	}

	/**
	 * Load options from DB
	 */
	protected function load_options() {
		return get_option( $this->option_slug );
	}
}
