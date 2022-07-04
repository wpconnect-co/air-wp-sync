<?php

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
    die;
}
?>
<?php wp_nonce_field( 'air-wp-sync-trigger-update', 'air-wp-sync-trigger-update-nonce' ); ?>

<div id="air-wp-sync-import">
    <button id="air-wp-sync-import-button" type="button" class="button" data-importer="<?php echo esc_attr( $post->ID ); ?>" <?php echo $import_button_enabled ? '' : 'disabled="disabled"'; ?>>
        <span class="dashicons dashicons-update"></span>
        <span class="label"><?php _e( 'Sync now', 'airwpsync' ); ?></span>
    </button>
    <span id="air-wp-sync-import-feedback"></span>
</div>

<?php if ( !$import_button_enabled ) : ?>
    <p><?php echo esc_html__( 'You will be able to sync your Airtable content once you have activated and published this connection.', 'airwpsync' ) ?></p>
<?php endif; ?>

<div id="air-wp-sync-import-stats">
    <?php echo $this->get_stats_html( $post->ID ); ?>
</div>

