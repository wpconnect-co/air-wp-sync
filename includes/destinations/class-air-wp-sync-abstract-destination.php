<?php

/**
 * Abstract Destination
 */
class Air_WP_Sync_Abstract_Destination {
	protected $slug;

	protected $fields;

	public function __construct() {
		add_filter( 'airwpsync/get_wp_fields', array( $this, 'add_fields' ) );
	}

	protected function get_my_mapping( $importer, $fields ) {
		$mappings   = ! empty( $importer->config()->get( 'mapping' ) ) ? $importer->config()->get( 'mapping' ) : array();
		$my_mapping = array();
		foreach ( $mappings as $mapping ) {
			$wp_field_parts = explode( '::', $mapping['wordpress'] );
			$wp_field_type  = $wp_field_parts[0];
			$wp_field       = $wp_field_parts[1];

			if ( $wp_field_type === $this->slug ) {
				$my_mapping[] = array_merge( $mapping, array( 'wordpress' => $wp_field ) );
			}
		}
		return $my_mapping;
	}

	public function add_fields( $fields ) {
		$group      = $this->get_group();
		$new_fields = $this->get_mapping_fields();
		$options    = array();
		foreach ( $new_fields as $field ) {
			$options[] = array_merge( $field, array( 'value' => $this->slug . '::' . $field['value'] ) );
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
}
