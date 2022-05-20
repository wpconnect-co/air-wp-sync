<?php

/**
 * Post Destination
 */
class Airtable_Sync_Post_Destination extends Airtable_Sync_Abstract_Destination {
	protected $slug = 'post';

	/**
	 * Constructor
	 */
	public function __construct() {
		parent::__construct();
		add_filter( 'airtable_sync_import_post_data', array( $this, 'add_to_post_data' ), 20, 3 );
	}

	protected function get_group() {
		return array(
			'label' => __( 'Post Data' ),
			'slug'  => 'post',
		);
	}

	protected function get_mapping_fields() {
		return array(
			'post_title'    => __( 'Post Title' ),
			'post_date'     => __( 'Post Date' ),
			'post_content'  => __( 'Post Content' ),
			'post_excerpt'  => __( 'Post Excerpt' ),
			'post_name'     => __( 'Post Name' ),
			'post_modified' => __( 'Post Modified' ),
		);
	}

	public function add_to_post_data( $post_data, $settings, $fields ) {
		$mapped_fields = $this->get_my_mapping( $settings, $fields );
		foreach ( $mapped_fields as $mapped_field ) {
			$value = $fields[ $mapped_field['airtable'] ] ?? false;
			if ( ! empty( $value ) ) {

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

				$post_data[ $mapped_field['wordpress'] ] = $value;
			}
		}
		return $post_data;
	}
}

new Airtable_Sync_Post_Destination();
