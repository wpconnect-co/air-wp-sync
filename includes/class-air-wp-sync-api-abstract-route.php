<?php

namespace Air_WP_Sync_Free;

use WP_REST_Server, WP_REST_Request;

/**
 * Abstract Route
 */
abstract class Air_WP_Sync_Api_Abstract_Route {

	/** @var string API namespace */
	protected $namespace = 'airwpsync/v1';

	/** @var string Route slug */
	protected $route;

	/** @var string Route methods */
	protected $methods = WP_REST_Server::READABLE;

	/** @var array List of available importers */
	protected $importers = array();

	/**
	 * Set hooks.
	 */
	public function __construct( $importers ) {
		$this->importers = $importers;

		add_action( 'rest_api_init', array( $this, 'register_route' ) );

		$this->set_hooks();
	}

	/**
	 * Register menu route.
	 */
	public function register_route() {
		register_rest_route(
			$this->namespace,
			$this->route,
			array(
				'methods'             => $this->methods,
				'callback'            => array( $this, 'run' ),
				'args'                => $this->get_route_args(),
				'permission_callback' => '__return_true',
			)
		);
	}

	/**
	 * Set hooks
	 */
	protected function set_hooks() {
	}

	/**
	 * Get route arguments.
	 */
	abstract protected function get_route_args();

	/**
	 * Generate and return the actual data.
	 */
	abstract public function run( WP_REST_Request $request);
}
