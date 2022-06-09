<?php

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
    die;
}
?>
<?php wp_nonce_field( 'airtable-sync-trigger-update', 'airtable-sync-trigger-update-nonce' ); ?>

<div id="airtable-sync-import">
    <button id="airtable-sync-import-button" type="button" class="button" data-importer="<?php echo esc_attr($post->ID); ?>" <?php echo $import_button_enabled ? '' : 'disabled="disabled"'; ?>>
        <span class="dashicons dashicons-update"></span>
        <span class="label"><?php _e('Sync now', 'airtable-sync'); ?></span>
    </button>
    <span id="airtable-sync-import-feedback"></span>
</div>

<?php if (!$import_button_enabled) : ?>
    <p><?php echo esc_html__('You will be able to sync your Airtable content once you saved and activated the importer.', 'at-sync') ?></p>
<?php endif; ?>

<div id="airtable-sync-import-stats">
    <?php include_once AIRTABLE_SYNC_PLUGIN_DIR . 'views/metabox-side/infos.php'; ?>
</div>

