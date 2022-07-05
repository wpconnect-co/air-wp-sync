<?php

/**
 * Plugin Settings class
 */
class Air_WP_Sync_Importer_Settings {
	/** @var array settings */
	protected $settings = array();

	/**
	 * Constructor
	 */
	public function __construct( $settings ) {
		$this->settings = is_array( $settings ) ? $settings : array();
	}

	/**
	 * Get a setting
	 */
	public function get( $key ) {
		return array_reduce(
			explode( '.', $key ),
			function ( $o, $p ) {
				return array_key_exists( $p, $o ) ? $o[ $p ] : false;
			},
			$this->settings
		);
	}

	/**
	 * Set a setting
	 */
	public function set( $key, $value ) {
		$this->settings[ $key ] = $value;
	}

	/**
	 * Get all settings as array
	 */
	public function to_array() {
		return $this->settings;
	}
}
