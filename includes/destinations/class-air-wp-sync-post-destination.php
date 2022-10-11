<?php

/**
 * Post Destination
 */
class Air_WP_Sync_Post_Destination extends Air_WP_Sync_Abstract_Destination {
	protected $slug = 'post';

	/**
	 * Constructor
	 */
	public function __construct() {
		parent::__construct();
		add_filter( 'airwpsync/import_post_data', array( $this, 'add_to_post_data' ), 20, 3 );
	}

	protected function get_group() {
		return array(
			'label' => __( 'Post', 'air-wp-sync' ),
			'slug'  => 'post',
		);
	}

	protected function get_mapping_fields() {
		return array(
			array(
				'value'   => 'post_title',
				'label'   => __( 'Title', 'air-wp-sync' ),
				'enabled' => true,
			),
			array(
				'value'   => 'post_content',
				'label'   => __( 'Content', 'air-wp-sync' ),
				'enabled' => true,
			),
			array(
				'value'   => 'post_excerpt',
				'label'   => __( 'Excerpt', 'air-wp-sync' ),
				'enabled' => true,
			),
			array(
				'value'   => 'post_name',
				'label'   => __( 'Slug', 'air-wp-sync' ),
				'enabled' => true,
			),
			array(
				'value'   => 'post_date',
				'label'   => __( 'Publication Date', 'air-wp-sync' ),
				'enabled' => true,
			),
		);
	}

	public function add_to_post_data( $post_data, $importer, $fields ) {
		$mapped_fields = $this->get_my_mapping( $importer, $fields );
		foreach ( $mapped_fields as $mapped_field ) {
			$value = $fields[ $mapped_field['airtable'] ] ?? '';
			if ( in_array(
				$mapped_field['wordpress'],
				array(
					'post_title',
					'post_name',
				),
				true
			) ) {
				$value = wp_strip_all_tags( $value );
			}

			if ( 'post_date' === $mapped_field['wordpress'] && ! empty( $value ) && false === strtotime( $value ) ) {
				throw new Exception( __( 'The Airtable field mapped to the publication date seems invalid.', 'air-wp-sync' ) );
			}
			$post_data[ $mapped_field['wordpress'] ] = $value;
		}
		return $post_data;
	}
}

new Air_WP_Sync_Post_Destination();
