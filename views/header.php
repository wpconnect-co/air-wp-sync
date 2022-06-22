<?php

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
    die;
}
?>

<div class="airtable-sync-admin-header">
  <h2>
    <a class="airtable-sync-admin-header-link" href="<?php echo esc_url( admin_url( 'edit.php?post_type=atsync-importer' ) ); ?>">
      <img class="airtable-sync-admin-header-logo" width="20" src="<?php echo esc_attr( plugins_url( 'assets/images/airtable-logo.svg', __DIR__ ) ); ?>"/>
      <span><?php _e( 'Airtable Sync', 'airtable-sync' ); ?></span>
    </a>
  </h2>
  <a class="airtable-sync-admin-header-wpco" href="https://wpconnect.co/" target="_blank">
      <img width="20" src="<?php echo esc_attr( plugins_url( 'assets/images/logo-wpconnect.png', __DIR__ ) ); ?>"/>
    </a>
</div>