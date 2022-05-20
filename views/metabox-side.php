<?php

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
    die;
}
?>
<?php wp_nonce_field( 'airtable-sync-trigger-update', 'airtable-sync-trigger-update-nonce' ); ?>

<div id="airtable-sync-import">
    <button id="airtable-sync-import-button" type="button" class="button" data-importer="<?php echo esc_attr($post->ID); ?>">
        <span class="dashicons dashicons-update"></span>
        <span class="label"><?php _e('Import Now', 'airtable-sync'); ?></span>
    </button>
    <span id="airtable-sync-import-feedback"></span>
</div>


<div id="airtable-sync-import-stats">
    <?php include_once AIRTABLE_SYNC_PLUGIN_DIR . 'views/metabox-side/infos.php'; ?>
</div>

