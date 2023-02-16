<?php

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
    die;
}
?>
<?php wp_nonce_field( 'air-wp-sync-trigger-update', 'air-wp-sync-trigger-update-nonce' ); ?>

<div id="airwpsync-import">
    <button id="airwpsync-import-button" type="button" class="button" data-importer="<?php echo esc_attr( $importer ? $importer->infos()->get('id') : '' ); ?>" x-bind:disabled="<?php echo ( 'publish' === get_post_status() ) ? 'configHasChanged()' : 'true' ?>">
        <span class="dashicons dashicons-update"></span>
        <span class="label"><?php esc_html_e( 'Sync now', 'air-wp-sync' ); ?></span>
    </button>
    <span id="airwpsync-import-feedback"></span>
</div>
<template x-if="<?php echo ( 'publish' === get_post_status() ) ? 'configHasChanged()' : 'true' ?>">
    <p><?php echo esc_html__( 'You will be able to sync your Airtable content once you have saved this connection.', 'air-wp-sync' ) ?></p>
</template>

<div id="airwpsync-import-stats">
    <?php echo $this->get_stats_html( $importer ? $importer->infos()->get('id') : 0 ); ?>
</div>

