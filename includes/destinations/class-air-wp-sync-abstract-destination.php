<?php

namespace Air_WP_Sync_Free;

/**
 * Abstract Destination
 */
abstract class Air_WP_Sync_Abstract_Destination {
	/** @var string Destination slug */
	protected $slug;

	/**
	 * Constructor
	 */
	public function __construct() {
		add_filter( 'airwpsync/get_wp_fields', array( $this, 'add_fields' ) );
		add_filter( 'airwpsync/features_by_post_type', array( $this, 'add_features_by_post_type' ), 10, 2 );
	}

	/**
	 * Add fields to mapping options
	 */
	public function add_fields( $fields ) {
		$group          = $this->get_group();
		$new_fields     = $this->get_mapping_fields();
		$options        = array();
		$default_option = array(
			'enabled'        => true,
			'allow_multiple' => false,
		);
		foreach ( $new_fields as $field ) {
			$options[] = array_merge( $default_option, $field, array( 'value' => $this->slug . '::' . $field['value'] ) );
		}

		$fields = array_merge_recursive(
			$fields,
			array(
				$group['slug'] => array(
					'options' => $options,
				),
			)
		);
		if ( ! empty( $group['label'] ) ) {
			$fields[ $group['slug'] ]['label'] = $group['label'];
		}
		return $fields;
	}

	/**
	 * Add field features for each post types
	 */
	public function add_features_by_post_type( $features, $post_type ) {
		$features[ $this->slug ] = $this->get_features_by_post_type( $post_type );
		return $features;
	}

	abstract protected function get_features_by_post_type( $post_type );

	/**
	 * Get mapped fields for our destination specifically
	 */
	protected function get_destination_mapping( $importer, $fields ) {
		$mapping             = ! empty( $importer->config()->get( 'mapping' ) ) ? $importer->config()->get( 'mapping' ) : array();
		$destination_mapping = array();
		foreach ( $mapping as $mapping_pair ) {
			$wp_field_parts = explode( '::', $mapping_pair['wordpress'] );
			$wp_field_group = $wp_field_parts[0] ? $wp_field_parts[0] : '';
			$wp_field       = $wp_field_parts[1] ? $wp_field_parts[1] : '';

			if ( $wp_field_group === $this->slug ) {
				$destination_mapping[] = array_merge( $mapping_pair, array( 'wordpress' => $wp_field ) );
			}
		}
		return $destination_mapping;
	}

	/**
	 * Get source type from Airtable id
	 */
	protected function get_source_type( $airtable_id, $importer ) {
		foreach ( $importer->get_airtable_fields() as $field ) {
			if ( $field->id === $airtable_id ) {
				// Use result type for computed fields (formula, lookup)
				return ! empty( $field->options->result->type ) ? $field->options->result->type : $field->type;
			}
		}
		return '';
	}

	/**
	 * Get airtable field definition by id
	 */
	protected function get_field_by_id( $airtable_id, $importer ) {
		foreach ( $importer->get_airtable_fields() as $field ) {
			if ( $field->id === $airtable_id ) {
				return $field;
			}
		}
		return '';
	}

	/**
	 * Get airtable value
	 */
	protected function get_airtable_value( $fields, $airtable_id, $importer ) {
		$source_type = $this->get_source_type( $airtable_id, $importer );
		// Get real field id if needed
		if ( preg_match( '/(.+)\.(.+)/', $airtable_id, $matches ) ) {
			$airtable_id = $matches[1];
		}

		$value = array_key_exists( $airtable_id, $fields ) ? $fields[ $airtable_id ] : '';

		// Handle object properties
		if ( preg_match( '/(.+)\.(.+)/', $source_type, $matches ) ) {
			$key = $matches[2];

			if ( is_array( $value ) ) {
				foreach ( $value as &$val ) {
					$val = is_object( $val ) ? $val->{$key} : '';
				}
			} else {
				$value = is_object( $value ) ? $value->{$key} : '';
			}
		}
		return $value;
	}
}
