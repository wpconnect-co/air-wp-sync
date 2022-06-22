<?php

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
    die;
}
?>

<table class="form-table">
    <tr valign="top">
        <th scope="row">
            <label for="active"><?php _e( 'Active', 'airtable-sync' ); ?></label>
        </th>
        <td>
            <label class="airtable-sync-toggle">
                <input class="airtable-sync-toggle-checkbox" name="active" type="checkbox" x-model="config.active" />
                <div class="airtable-sync-toggle-switch"></div>
            </label>
        </td>
    </tr>
    <tr valign="top">
        <th scope="row">
            <label for="api_key">
                <span><?php _e( 'API Key', 'airtable-sync' ); ?></span>
                <span class="atsync-tooltip" aria-label="<?php echo esc_attr__('Visit your Airtable <a href="https://airtable.com/account" target="_blank">account overview page</a> to generate an API key.', 'airtable-sync') ?>">?</span>
            </label>
        </th>
        <td class="form-required">
            <input class="regular-text ltr" name="api_key" type="text" x-model="config.api_key" />
        </td>
    </tr>
    <tr valign="top">
        <th scope="row">
            <label for="app_id">
                <span><?php _e( 'App ID', 'airtable-sync' ); ?></span>
                <span class="atsync-tooltip" aria-label="<?php echo esc_attr__('Open your database on Airtable and look at the URL in your browser bar. The app ID is the part starting with ‘app’ and located between two slashes.', 'airtable-sync') ?>">?</span>
            </label>
        </th>
        <td class="form-required">
            <input class="regular-text ltr" name="app_id" type="text" x-model="config.app_id" />
        </td>
    </tr>
    <tr valign="top">
        <th scope="row">
            <label for="table">
                <span><?php _e( 'Table ID', 'airtable-sync' ); ?></span>
                <span class="atsync-tooltip" aria-label="<?php echo esc_attr__('Enter the name of the table from which you want to synchronize your posts. You can also use the part starting with ‘tbl’ located between two slashes in the URL.', 'airtable-sync') ?>">?</span>
            </label>
        </th>
        <td class="form-required">
            <input class="regular-text ltr" name="table" type="text" x-model="config.table" />
        </td>
    </tr>
</table>
<input type="hidden" name="content" :value="JSON.stringify(config)"/>
