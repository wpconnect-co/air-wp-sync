<?php

namespace Air_WP_Sync_Free;

use WP_REST_Request, WP_REST_Response;
use Exception;
use WP_Error;

/**
 * Import Route.
 */
class Air_WP_Sync_Api_Import_Route extends Air_WP_Sync_Api_Abstract_Route {

	/** @var string Route slug */
	protected $route = 'import/(?P<importer_hash>[^/]+)';

	/** @var string Route methods */
	protected $methods = array( 'GET', 'POST' );

	/**
	 * Set hooks
	 */
	protected function set_hooks() {
	}

	/**
	 * Get route arguments.
	 */
	protected function get_route_args() {
		return array(
			'importer_hash' => array(
				'required'          => true,
				'validate_callback' => array( $this, 'validate_importer_hash' ),
			),
		);
	}

	/**
	 * Validate importer parameter.
	 */
	public function validate_importer_hash( $param, $request, $key ) {
		return false !== $this->get_importer_by_hash( $param );
	}


	/**
	 * Get importer instance from hash
	 */
	protected function get_importer_by_hash( $hash ) {
		return array_reduce(
			Air_WP_Sync_Helper::get_importers(),
			function( $result, $importer ) use ( $hash ) {
				return $importer->infos()->get( 'hash' ) === $hash ? $importer : $result;
			},
			false
		);
	}

	/**
	 * Run importer
	 */
	public function run( WP_REST_Request $request ) {
		try {
			$importer_hash = $request->get_param( 'importer_hash' );
			$importer      = $this->get_importer_by_hash( $importer_hash );

			if ( ! $importer ) {
				throw new Exception( 'No connection found.' );
			}

			// Cancel any ongoing run
			$importer->end_run( 'cancel' );
			// Run a new import
			$result = $importer->run();

			if ( is_wp_error( $result ) ) {
				throw new Exception( $result->get_error_message() );
			}

			return new WP_REST_Response(
				array(
					'success' => true,
				)
			);
		} catch ( Exception $e ) {
			return new WP_Error( 'error', $e->getMessage() );
		}
	}
}
