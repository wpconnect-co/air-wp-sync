<?php

/**
 * Default Source
 */
class Air_WP_Sync_Default_Source {
	/** @var Parsedown parsedown */
	protected $parsedown;

	/**
	 * Constructor
	 */
	public function __construct() {
		$this->parsedown = new Air_WP_Sync_Parsedown();

		add_filter( 'airwpsync/import_record_fields', array( $this, 'convert_fields' ), 10, 2 );
	}

	/**
	 * Convert fields to marksown if needed
	 */
	public function convert_fields( $fields, $importer ) {
		foreach ( $fields as $field_name => &$field ) {
			if ( $this->is_markdown( $field_name, $importer ) && is_string( $field ) ) {
				$field = $this->convert_markdown( $field );
			}
		}
		return $fields;
	}

	/**
	 * Check if field needs markdown conversion
	 */
	protected function is_markdown( $field_name, $importer ) {
		$mappings = ! empty( $importer->config()->get( 'mapping' ) ) ? $importer->config()->get( 'mapping' ) : array();
		foreach ( $mappings as $mapping ) {
			if ( $mapping['airtable'] === $field_name ) {
				return $mapping['markdown'] ?? false;
			}
		}
		return false;
	}

	/**
	 * Convert Markdown to HTML
	 */
	protected function convert_markdown( $text ) {
		// Fix double backslash esacaping
		$text = str_replace( '\_', '_', $text );
		$html = $this->parsedown->text( $text );

		if ( $html ) {
			// Add target blank to all links
			$html = mb_convert_encoding( $html, 'HTML-ENTITIES', 'UTF-8' );
			$dom  = new DOMDocument();
			$dom->loadHTML( $html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD );

			foreach ( $dom->getElementsByTagName( 'a' ) as $link ) {
				$link->setAttribute( 'target', '_blank' );
			}
			$html = $dom->saveHTML();
		}
		return $html;
	}
}

new Air_WP_Sync_Default_Source();
