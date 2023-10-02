<?php

namespace Air_WP_Sync_Free;

use WP_Error;

defined( 'ABSPATH' ) || exit;

/**
 * Licensing class
 */
class Air_WP_Sync_Licensing {
	/** @var string API Server url */
	protected $url;

	/** @var int EDD Product ID */
	protected $product_id;

	/**
	 * Constructor
	 */
	public function __construct( $url, $product_id ) {
		$this->url        = $url;
		$this->product_id = $product_id;
	}

	/**
	* Activate a license.
	*
	* @return string|WP_Error
	*/
	public function activate( $license = '' ) {
		$args = array(
			'timeout' => 25,
			'body'    => array(
				'edd_action'  => 'activate_license',
				'license'     => $license,
				'item_id'     => $this->product_id,
				'url'         => str_ireplace( array( 'http://', 'https://' ), '', home_url() ),
				'environment' => function_exists( 'wp_get_environment_type' ) ? wp_get_environment_type() : 'production',
			),
		);

		$response = wp_remote_post( $this->url, apply_filters( 'airwpsync/licensing/request_args', $args ) );

		if ( is_wp_error( $response ) ) {
			$error = $response->get_error_message();
		} elseif ( 200 !== wp_remote_retrieve_response_code( $response ) ) {
			$error = sprintf(
				/* translators: the HTTP response code */
				__( 'WP connect server returned an HTTP error, code: %s', 'air-wp-sync' ),
				wp_remote_retrieve_response_code( $response )
			);
		}

		if ( ! isset( $error ) ) {
			$license_data = json_decode( wp_remote_retrieve_body( $response ) );
			if ( true === $license_data->success ) {
				return $license_data->license;
			}

			switch ( $license_data->error ) {
				case 'expired':
					$error = sprintf(
						/* translators: the license key expiration date */
						__( 'Your license key expired on %s.', 'air-wp-sync' ),
						date_i18n( get_option( 'date_format' ), strtotime( $license_data->expires, current_time( 'timestamp' ) ) )
					);
					break;
				case 'disabled':
				case 'revoked':
					$error = __( 'Your license key has been disabled.', 'air-wp-sync' );
					break;
				case 'missing':
					$error = __( 'Invalid license.', 'air-wp-sync' );
					break;
				case 'invalid':
				case 'site_inactive':
					$error = __( 'Your license is not active for this URL.', 'air-wp-sync' );
					break;
				case 'no_activations_left':
					$error = __( 'Your license key has reached its activation limit.', 'air-wp-sync' );
					break;
				default:
					$error = __( 'An error occurred, please try again.', 'air-wp-sync' );
					break;
			}
		}

		return new WP_Error( 'license_activation_api_error', $error );
	}

	/**
	* Deactivate a license.
	*
	* @return string|WP_Error
	*/
	public function deactivate( $license = '' ) {
		$args = array(
			'timeout' => 25,
			'body'    => array(
				'edd_action'  => 'deactivate_license',
				'license'     => $license,
				'item_id'     => $this->product_id,
				'url'         => str_ireplace( array( 'http://', 'https://' ), '', home_url() ),
				'environment' => function_exists( 'wp_get_environment_type' ) ? wp_get_environment_type() : 'production',
			),
		);

		$response = wp_remote_post( $this->url, apply_filters( 'airwpsync/licensing/request_args', $args ) );

		if ( is_wp_error( $response ) ) {
			$error = $response->get_error_message();
		} elseif ( 200 !== wp_remote_retrieve_response_code( $response ) ) {
			$error = sprintf(
				/* translators: the HTTP response code */
				__( 'WP connect server returned an HTTP error, code: %s', 'air-wp-sync' ),
				wp_remote_retrieve_response_code( $response )
			);
		}

		if ( isset( $error ) ) {
			return new WP_Error( 'license_deactivation_api_error', $error );
		}

		$license_data = json_decode( wp_remote_retrieve_body( $response ) );
		return $license_data->license;
	}
}
