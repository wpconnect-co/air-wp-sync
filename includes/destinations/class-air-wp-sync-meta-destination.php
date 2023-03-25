<?php

namespace Air_WP_Sync_Free;

/**
 * Metas Destination
 */
class Air_WP_Sync_Meta_Destination extends Air_WP_Sync_Abstract_Destination {
	/** @var string Destination slug */
	protected $slug = 'meta';

	/** @var Air_WP_Sync_Markdown_Formatter Markdown formatter */
	protected $markdown_formatter;

	/** @var Air_WP_Sync_Attachment_Formatter Attachment formatter */
	protected $attachment_formatter;

	/**
	 * Constructor
	 */
	public function __construct( $markdown_formatter, $attachment_formatter ) {
		parent::__construct();

		$this->markdown_formatter   = $markdown_formatter;
		$this->attachment_formatter = $attachment_formatter;

		add_action( 'airwpsync/import_record_after', array( $this, 'add_metas' ), 10, 4 );
		add_action( 'airwpsync/metabox_mapping_wordpress_after', array( $this, 'add_mapping_template' ) );
	}

	/**
	 * Handle post meta importing
	 */
	public function add_metas( $importer, $fields, $record, $post_id ) {
		$mapped_fields = $this->get_destination_mapping( $importer, $fields );
		foreach ( $mapped_fields as $mapped_field ) {
			// Get meta value
			$value = $this->get_airtable_value( $fields, $mapped_field['airtable'], $importer );
			$value = $this->format( $value, $mapped_field, $importer, $post_id );
			// Get meta key
			$key = '';
			if ( '_thumbnail_id' === $mapped_field['wordpress'] ) {
				$key = $mapped_field['wordpress'];
			} elseif ( ! empty( $mapped_field['options']['name'] ) ) {
				$key = $mapped_field['options']['name'];
			}
			// Save meta
			if ( ! empty( $key ) ) {
				update_post_meta( $post_id, $key, $value );
			}
		}
	}

	/**
	 * Output admin extra settings HTML
	 */
	public function add_mapping_template() {
		// phpcs:ignore ?>
		<template x-if="field.wordpress === 'meta::custom_field'">
			<div class="airwpsync-field form-required">
				<label for="customfield[]">
					<span><?php esc_html_e( 'Custom Field', 'air-wp-sync' ); ?></span>
					<span class="airwpsync-required" aria-hidden="true">*</span>
					<span class="screen-reader-text"><?php esc_html_e( '(required)', 'air-wp-sync' ); ?></span>
				</label>
				<input x-model="field.options.name" type="text" name="customfield[]" class="regular-text ltr">
			</div>
		</template>
		<?php
	}

	/**
	 * Add field features for each post types
	 */
	protected function get_features_by_post_type( $post_type ) {
		$features = array(
			'custom_field',
		);

		if ( post_type_supports( $post_type, 'thumbnail' ) ) {
			$features[] = '_thumbnail_id';
		}

		return $features;
	}

	/**
	 * Assign fields to mapping group
	 */
	protected function get_group() {
		return array(
			'slug' => 'post',
		);
	}

	/**
	 * Get mapping fields
	 */
	protected function get_mapping_fields() {
		return array(
			array(
				'value'             => '_thumbnail_id',
				'label'             => __( 'Featured Image', 'air-wp-sync' ),
				'enabled'           => true,
				'supported_sources' => array(
					'multipleAttachments',
				),
			),
			array(
				'value'             => 'custom_field',
				'label'             => __( 'Custom Field...', 'air-wp-sync' ),
				'enabled'           => true,
				'allow_multiple'    => true,
				'supported_sources' => array(
					'autoNumber',
					'barcode.type',
					'barcode.text',
					'checkbox',
					'count',
					'createdBy.id',
					'createdBy.email',
					'createdBy.name',
					'currency',
					'date',
					'dateTime',
					'duration',
					'email',
					'externalSyncSource',
					'lastModifiedBy.id',
					'lastModifiedBy.email',
					'lastModifiedBy.name',
					'lastModifiedTime',
					'multipleAttachments',
					'multipleCollaborators.id',
					'multipleCollaborators.email',
					'multipleCollaborators.name',
					'multipleRecordLinks',
					'multipleSelects',
					'multilineText',
					'number',
					'percent',
					'phoneNumber',
					'rating',
					'richText',
					'rollup',
					'singleCollaborator.id',
					'singleCollaborator.email',
					'singleCollaborator.name',
					'singleLineText',
					'singleSelect',
					'url',
				),
			),
		);
	}

	/**
	 * Format imported value
	 */
	protected function format( $value, $mapped_field, $importer, $post_id ) {
		$airtable_id = $mapped_field['airtable'];
		$destination = $mapped_field['wordpress'];
		$source_type = $this->get_source_type( $airtable_id, $importer );

		if ( '_thumbnail_id' === $destination ) {
			// Keep first attachment from multipleAttachments
			if ( is_array( $value ) ) {
				$value = array_shift( $value );
			}
			// Import as media and get attachment ID
			$value = $this->attachment_formatter->format( $value, $importer, $post_id );
			if ( is_array( $value ) ) {
				$value = array_shift( $value );
			}
			if ( ! empty( $value ) && ! is_int( $value ) ) {
				$value = null;
			}
		} else {
			// Markdown
			if ( 'richText' === $source_type ) {
				$value = $this->markdown_formatter->format( $value );
			}
			// Attachments
			elseif ( 'multipleAttachments' === $source_type ) {
				$value = $this->attachment_formatter->format( $value, $importer, $post_id );
			}
			// Checkbox
			elseif ( 'checkbox' === $source_type ) {
				// Convert boolean to 0|1
				$value = (int) filter_var( $value, FILTER_VALIDATE_BOOLEAN );
			}
		}

		return $value;
	}

	/**
	 * Check if source attachment is an image
	 */
	protected function check_if_image( $value ) {
		$type_parts = explode( '/', $value->type );
		return 'image' === $type_parts[0] ? $value : null;
	}
}
