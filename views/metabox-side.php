<?php

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
    die;
}
?>
<?php wp_nonce_field( 'air-wp-sync-trigger-update', 'air-wp-sync-trigger-update-nonce' ); ?>

<div id="air-wp-sync-import">
    <button id="air-wp-sync-import-button" type="button" class="button" data-importer="<?php echo esc_attr( $importer ? $importer->infos()->get('id') : '' ); ?>" x-bind:disabled="JSON.stringify(config) !== originalConfigJson">
        <span class="dashicons dashicons-update"></span>
        <span class="label"><?php _e( 'Sync now', 'airwpsync' ); ?></span>
    </button>
    <span id="air-wp-sync-import-feedback"></span>
</div>
<template x-if="JSON.stringify(config) !== originalConfigJson">
    <p><?php echo esc_html__( 'You will be able to sync your Airtable content once you have saved this connection.', 'airwpsync' ) ?></p>
</template>

<div id="air-wp-sync-import-stats">
    <?php echo $this->get_stats_html( $importer ? $importer->infos->get('id') : 0 ); ?>
</div>

