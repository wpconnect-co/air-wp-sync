<?php

/**
 * Metas Destination
 */
class Airtable_Sync_Meta_Destination extends Airtable_Sync_Abstract_Destination {
	protected $slug = 'meta';

	/**
	 * Constructor
	 */
	public function __construct() {
		parent::__construct();
		add_action( 'airtable_sync_import_record_after', array( $this, 'add_metas' ), 10, 4 );
	}

	protected function get_group() {
		return array(
			'slug' => 'post',
		);
	}

	protected function get_mapping_fields() {
		return array(
			array(
				'value'   => '_thumbnail_id',
				'label'   => __( 'Featured Image' ),
				'enabled' => true,
			),
			array(
				'value'   => 'custom_field',
				'label'   => __( 'Custom Field (Pro version, coming soon)' ),
				'enabled' => false,
			),
		);
	}

	public function add_metas( $importer, $fields, $record, $post_id ) {
		$mapped_fields = $this->get_my_mapping( $importer->settings, $fields );
		foreach ( $mapped_fields as $mapped_field ) {
			if ( '_thumbnail_id' === $mapped_field['wordpress'] ) {
				$value = $fields[ $mapped_field['airtable'] ] ?? false;
				if ( is_array( $value ) ) {
					$value = array_shift( $value );
				}
				$key = $mapped_field['wordpress'];
			} else {
				$value = $fields[ $mapped_field['airtable'] ] ?? false;
				$key   = $mapped_field['options']['name'] ?? false;
			}

			if ( ! empty( $value ) && ! empty( $key ) ) {
				update_post_meta( $post_id, $key, $value );
			}
		}
	}
}

new Airtable_Sync_Meta_Destination();
