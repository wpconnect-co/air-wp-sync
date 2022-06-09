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
            <label for="api_key"><?php _e( 'API Key', 'airtable-sync' ); ?></label>
        </th>
        <td class="form-required">
            <input class="regular-text ltr" name="api_key" type="text" x-model="config.api_key" />
        </td>
    </tr>
    <tr valign="top">
        <th scope="row">
            <label for="app_id"><?php _e( 'App ID', 'airtable-sync' ); ?></label>
        </th>
        <td class="form-required">
            <input class="regular-text ltr" name="app_id" type="text" x-model="config.app_id" />
        </td>
    </tr>
    <tr valign="top">
        <th scope="row">
            <label for="table"><?php _e( 'Table', 'airtable-sync' ); ?></label>
        </th>
        <td class="form-required">
            <input class="regular-text ltr" name="table" type="text" x-model="config.table" />
        </td>
    </tr>
</table>
<input type="hidden" name="content" :value="JSON.stringify(config)"/>
