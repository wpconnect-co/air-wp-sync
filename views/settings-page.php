<?php

/**
 * Display the plugin settings page.
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
    die;
}
?>
<div class="wrap">

    <h2><?php esc_html_e( 'Settings', 'air-wp-sync' ); ?></h2>

    <form method="post">

        <?php wp_nonce_field( 'air-wp-sync-settings-form' ); ?>

        <table class="form-table">
            <tr valign="top">
                <th scope="row">
                    <label for="license_key">
                        <span><?php esc_html_e( 'License Key', 'air-wp-sync' ); ?></span>
                        <span class="airwpsync-tooltip" aria-label="<?php echo esc_attr__( 'Get your License Key from your <a href="https://wpconnect.co/my-account/" target="_blank">WP connect account</a>', 'air-wp-sync') ?>">?</span>
                    </label>
                </th>
                <td>
                    <div>
                        <input class="regular-text ltr"
                            type="text"
                            name="license_key"
                            value="<?php echo esc_attr( $license_key ); ?>" />
                        <?php if ( 'valid' === $license_status ) : ?>
                            <button name="air-wp-sync-license-deactivate" class="button airwpsync-button-delete"><?php esc_html_e( 'De-activate', 'air-wp-sync' ); ?></button>
                            <p class="description airwpsync-valid"><?php esc_html_e( 'Your license is valid and activated.', 'air-wp-sync' ); ?></p>
                        <?php else : ?>
                            <button name="air-wp-sync-license-activate" class="button airwpsync-button-success"><?php esc_html_e( 'Activate', 'air-wp-sync' ); ?></button>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
        </table>
        <div id="poststuff"></div>

        <p class="submit">
            <input class="button button-primary"
                   type="submit"
                   name="air-wp-sync-settings-update"
                   value="<?php esc_html_e( 'Update settings', 'air-wp-sync' ); ?>" />
        </p>
    </form>
</div>