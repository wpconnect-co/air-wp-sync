<?php

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
    die;
}
?>

<table class="form-table">
    <?php wp_nonce_field( 'air-wp-sync-check-airtable-settings', 'air-wp-sync-check-airtable-settings-nonce' ); ?>
    <tr valign="top">
        <th scope="row">
            <label for="api_key">
                <span><?php _e( 'API Key', 'airwpsync' ); ?></span>
                <span class="airwpsync-tooltip" aria-label="<?php echo esc_attr__('Visit your Airtable <a href="https://airtable.com/account" target="_blank">account overview page</a> to generate an API key.', 'airwpsync') ?>">?</span>
            </label>
        </th>
        <td>
            <div :class="'form-required ' + getValidationCssClass('apiKey')">
                <input class="regular-text ltr" name="api_key" type="text" x-model="config.api_key" @blur="checkAirtableSettings" />
            </div>
        </td>
    </tr>
    <tr valign="top">
        <th scope="row">
            <label for="app_id">
                <span><?php _e( 'App ID', 'airwpsync' ); ?></span>
                <span class="airwpsync-tooltip" aria-label="<?php echo esc_attr__('Open your database on Airtable and look at the URL in your browser bar. The app ID is the part starting with ‘app’ and located between two slashes.', 'airwpsync') ?>">?</span>
            </label>
        </th>
        <td>
            <div :class="'form-required ' + getValidationCssClass('appId')">
                <input class="regular-text ltr" name="app_id" type="text" x-model="config.app_id" @blur="checkAirtableSettings" />
            </div>
        </td>
    </tr>
    <tr valign="top">
        <th scope="row">
            <label for="table">
                <span><?php _e( 'Table ID', 'airwpsync' ); ?></span>
                <span class="airwpsync-tooltip" aria-label="<?php echo esc_attr__('Enter the name of the table from which you want to synchronize your posts. You can also use the part starting with ‘tbl’ located between two slashes in the URL.', 'airwpsync') ?>">?</span>
            </label>
        </th>
        <td>
            <div :class="'form-required ' + getValidationCssClass('table')">
                <input class="regular-text ltr" name="table" type="text" x-model="config.table" @blur="checkAirtableSettings" />
            </div>
        </td>
    </tr>
</table>
<input type="hidden" name="content" :value="JSON.stringify(config)"/>
