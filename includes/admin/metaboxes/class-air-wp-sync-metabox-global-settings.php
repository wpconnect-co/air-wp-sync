<?php

namespace Air_WP_Sync_Free;

use Exception;

/**
 * Air_WP_Sync_Metabox_Global_Settings
 */
class Air_WP_Sync_Metabox_Global_Settings {

	/**
	 * Filters class instance.
	 *
	 * @var Air_WP_Sync_Filters
	 */
	protected $filters;

	/**
	 * Constructor
	 *
	 * @param Air_WP_Sync_Filters $filters Filters class instance.
	 */
	public function __construct( $filters ) {
		$this->filters = $filters;

		add_action( 'add_meta_boxes', array( $this, 'add_meta_box' ) );
		add_action( 'wp_ajax_air_wp_sync_get_airtable_bases', array( $this, 'get_airtable_bases' ) );
		add_action( 'wp_ajax_air_wp_sync_get_airtable_tables', array( $this, 'get_airtable_tables' ) );
		add_action( 'wp_ajax_air_wp_sync_get_airtable_table_users', array( $this, 'get_airtable_table_users' ) );
		add_action( 'wp_ajax_air_wp_sync_get_airtable_table_records', array( $this, 'get_airtable_table_records' ) );
		add_action( 'wp_ajax_air_wp_sync_check_formula_filter', array( $this, 'check_formula_filter' ) );
	}

	/**
	 * Add metabox
	 */
	public function add_meta_box() {
		add_meta_box(
			'airwpsync-global-settings',
			__( 'Airtable Settings', 'air-wp-sync' ),
			array( $this, 'display' ),
			'airwpsync-connection',
			'normal',
			'high'
		);
	}

	/**
	 * Output metabox HTML
	 */
	public function display() {
		include_once AIR_WP_SYNC_PLUGIN_DIR . 'views/metabox-airtable-settings.php';
	}

	/**
	 * Get a text value from the POST data. The nonce is verified by the AJAX handlers calling this method.
	 *
	 * @param string $key POST key.
	 * @return string Sanitized value, or an empty string.
	 */
	protected function get_posted_text( $key ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		if ( ! isset( $_POST[ $key ] ) || ! is_string( $_POST[ $key ] ) ) {
			return '';
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		return sanitize_text_field( wp_unslash( $_POST[ $key ] ) );
	}

	/**
	 * Get a list of text values from the POST data (e.g. `search[]`). The nonce is verified by the AJAX handlers calling this method.
	 *
	 * @param string $key POST key.
	 * @return string[] Sanitized values.
	 */
	protected function get_posted_text_list( $key ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		if ( ! isset( $_POST[ $key ] ) || ! is_array( $_POST[ $key ] ) ) {
			return array();
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		return array_values( array_filter( array_map( 'sanitize_text_field', array_filter( wp_unslash( $_POST[ $key ] ), 'is_string' ) ), 'strlen' ) );
	}

	public function get_airtable_bases() {
		// Nonce check
		check_ajax_referer( 'air-wp-sync-ajax', 'nonce' );
		Air_WP_Sync_Helper::check_ajax_admin_user_access();

		// Get data
		$api_key = $this->get_posted_text( 'apiKey' );
		if ( '' === $api_key ) {
			wp_die();
		}

		try {
			$offset = null;
			$bases  = array();

			if ( strpos( $api_key, 'key' ) === 0 ) {
				/* translators: %1$s = access token creation URL */
				throw new Exception( sprintf( __( 'This looks like a user API key that is now deprecated. Please replace it with a <a href="%1$s" target="_blank">personal access token</a>.', 'air-wp-sync' ), 'https://airtable.com/developers/web/guides/personal-access-tokens' ) );
			}

			$client = new Air_WP_Sync_Airtable_Api_Client( $api_key );

			do {
				$options = array( 'offset' => $offset );
				$result  = $client->list_bases( $offset );
				$offset  = $result->offset ?? null;
				$bases   = array_merge( $bases, $result->bases );
			} while ( ! is_null( $offset ) );

			wp_send_json_success(
				array(
					'bases' => $bases,
				)
			);
		} catch ( Exception $e ) {
			wp_send_json_error(
				array(
					'error' => $e->getMessage(),
				)
			);
		}
	}

	public function get_airtable_tables() {
		// Nonce check
		check_ajax_referer( 'air-wp-sync-ajax', 'nonce' );
		Air_WP_Sync_Helper::check_ajax_admin_user_access();

		// Get data
		$api_key = $this->get_posted_text( 'apiKey' );
		$app_id  = $this->get_posted_text( 'appId' );
		if ( '' === $api_key || '' === $app_id ) {
			wp_die();
		}

		$options = json_decode( $this->get_posted_text( 'options' ), true );
		if ( ! is_array( $options ) ) {
			$options = array();
		}

		try {
			$offset = null;
			$bases  = array();

			$client = new Air_WP_Sync_Airtable_Api_Client( $api_key );
			$result = $client->get_tables( $app_id );
			$tables = $result->tables;

			foreach ( $tables as &$table ) {
				$table->fields = apply_filters( 'airwpsync/get_table_fields', $table->fields, $app_id, $client, $options );
				foreach ( $table->fields as $field ) {
					$field->name = Air_WP_Sync_Helper::decode_emoji( $field->name );
				}
				$table->filters = $this->filters->get_filters_from_fields( $table->fields );
			}

			wp_send_json_success(
				array(
					'tables' => $tables,
				)
			);
		} catch ( Exception $e ) {
			wp_send_json_error(
				array(
					'error' => $e->getMessage(),
				)
			);
		}
	}

	/**
	 * Ajax action to get users from Airtable collaborator field from a specific table.
	 *
	 * @return void
	 */
	public function get_airtable_table_users() {
		// Nonce check.
		check_ajax_referer( 'air-wp-sync-ajax', 'nonce' );
		Air_WP_Sync_Helper::check_ajax_admin_user_access();

		// Get data.
		$api_key         = $this->get_posted_text( 'apiKey' );
		$app_id          = $this->get_posted_text( 'appId' );
		$table_id        = $this->get_posted_text( 'table' );
		$user_field_name = $this->get_posted_text( 'userFieldName' );
		$search          = $this->get_posted_text( 'search' );
		$search_multi    = $this->get_posted_text_list( 'search' );
		if ( '' === $api_key || '' === $app_id || '' === $table_id || '' === $user_field_name || ( '' === $search && empty( $search_multi ) ) ) {
			wp_die();
		}
		try {
			$client = new Air_WP_Sync_Airtable_Api_Client( $api_key );

			$filter_by_formula = '';
			if ( ! empty( $search_multi ) ) {
				$filter_by_formula = 'OR(';
				foreach ( $search_multi as $search_term ) {
					$filter_by_formula .= sprintf(
						'FIND(%s,%s)',
						$this->filters->escape_formula_column_value( $search_term ),
						$this->filters->escape_formula_column_name( $user_field_name )
					) . ',';
				}
				$filter_by_formula  = rtrim( $filter_by_formula, ',' );
				$filter_by_formula .= ')';
			} else {
				$filter_by_formula .= sprintf(
					'FIND(%s,%s)',
					$this->filters->escape_formula_column_value( $search ),
					$this->filters->escape_formula_column_name( $user_field_name )
				);
			}

			$result = $client->list_records(
				$app_id,
				$table_id,
				array(
					'pageSize'        => 10,
					'fields'          => array( $user_field_name ),
					'filterByFormula' => $filter_by_formula,
				)
			);

			$users = array_map(
				function ( $record ) use ( $user_field_name ) {
					return $record->fields->{$user_field_name};
				},
				$result->records ?? array()
			);

			wp_send_json_success(
				$users
			);
		} catch ( Exception $e ) {
			wp_send_json_error(
				array(
					'error' => $e->getMessage(),
				)
			);
		}
	}

	/**
	 * Ajax action to get records from Airtable link to another record field from a specific table.
	 *
	 * @return void
	 */
	public function get_airtable_table_records() {
		// Nonce check.
		check_ajax_referer( 'air-wp-sync-ajax', 'nonce' );
		Air_WP_Sync_Helper::check_ajax_admin_user_access();

		// Get data.
		$api_key           = $this->get_posted_text( 'apiKey' );
		$app_id            = $this->get_posted_text( 'appId' );
		$table_id          = $this->get_posted_text( 'table' );
		$record_field_name = $this->get_posted_text( 'recordFieldName' );
		$search            = $this->get_posted_text( 'search' );
		$search_multi      = $this->get_posted_text_list( 'search' );
		if ( '' === $api_key || '' === $app_id || '' === $table_id || '' === $record_field_name || ( '' === $search && empty( $search_multi ) ) ) {
			wp_die();
		}
		try {
			$client = new Air_WP_Sync_Airtable_Api_Client( $api_key );

			$filter_by_formula = '';
			if ( ! empty( $search_multi ) ) {
				$filter_by_formula = 'OR(';
				foreach ( $search_multi as $search_term ) {
					$filter_by_formula .= sprintf(
						'FIND(%s,%s)',
						$this->filters->escape_formula_column_value( $search_term ),
						$this->filters->escape_formula_column_name( $record_field_name )
					) . ',';
				}
				$filter_by_formula  = rtrim( $filter_by_formula, ',' );
				$filter_by_formula .= ')';
			} else {
				$filter_by_formula .= sprintf(
					'FIND(%s,%s)',
					$this->filters->escape_formula_column_value( $search ),
					$this->filters->escape_formula_column_name( $record_field_name )
				);
			}

			$result = $client->list_records(
				$app_id,
				$table_id,
				array(
					'pageSize'        => 10,
					'fields'          => array( $record_field_name ),
					'filterByFormula' => $filter_by_formula,
					'cellFormat'      => 'string',
					'timeZone'        => 'GMT',
					'userLocale'      => 'en-gb',
				)
			);

			$records_value = array_reduce(
				$result->records ?? array(),
				function ( $carry, $record ) use ( $record_field_name, $search ) {
					$records_values = array_map( 'trim', explode( ',', $record->fields->{$record_field_name} ) );
					// Filter again the values, some of them might have been added because there are in the same cell.
					$records_values = array_filter(
						$records_values,
						function ( $field_records_value ) use ( $search ) {
							return mb_strpos( $field_records_value, $search ) !== false;
						}
					);
					$records_values = array_values( $records_values );
					return array_merge( $carry, $records_values );
				},
				array()
			);

			$records_value = array_unique( $records_value );

			$records_value = array_map(
				function ( $record_value ) {
					return array(
						'id'   => $record_value,
						'name' => $record_value,
					);
				},
				$records_value
			);

			wp_send_json_success(
				$records_value
			);
		} catch ( Exception $e ) {
			wp_send_json_error(
				array(
					'error' => $e->getMessage(),
				)
			);
		}
	}

	public function check_formula_filter() {
		// Nonce check
		check_ajax_referer( 'air-wp-sync-ajax', 'nonce' );
		Air_WP_Sync_Helper::check_ajax_admin_user_access();

		// Get data
		$api_key        = $this->get_posted_text( 'apiKey' );
		$app_id         = $this->get_posted_text( 'appId' );
		$table          = $this->get_posted_text( 'table' );
		$view           = $this->get_posted_text( 'view' );
		$formula_filter = $this->get_posted_text( 'formulaFilter' );
		if ( '' === $api_key || '' === $app_id || '' === $table ) {
			wp_die();
		}
		$nonce = wp_create_nonce( 'air-wp-sync-ajax' );

		$options = array();
		if ( ! empty( $view ) ) {
			$options['view'] = $view;
		}
		if ( ! empty( $formula_filter ) ) {
			$options['filterByFormula'] = $formula_filter;
		} else {
			wp_send_json_error(
				array(
					'nonce'   => $nonce,
					'message' => __( 'No formula to check', 'air-wp-sync' ),
				)
			);
		}

		try {
			$client  = new Air_WP_Sync_Airtable_Api_Client( $api_key );
			$records = $client->list_records( $app_id, $table, $options );

			wp_send_json_success(
				array(
					'nonce' => $nonce,
				)
			);
		} catch ( Exception $e ) {
			// TODO: translate error message
			// if ( strpos( $e->getMessage(), 'Airtable API: The formula for filtering records is invalid' ) > -1 ) {
			// }

			wp_send_json_error(
				array(
					'nonce' => $nonce,
					'error' => $e->getMessage(),
				)
			);
		}
	}
}
