<?php

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
    die;
}
?>

<table class="form-table">
    <tr valign="top">
        <th scope="row">
            <label for="enabled"><?php _e( 'Enable', 'airtable-sync' ); ?></label>
        </th>
        <td>
            <label class="airtable-sync-toggle">
                <input class="airtable-sync-toggle-checkbox" name="at-sync::scheduled_sync::enabled" type="checkbox" x-model="config.scheduled_sync.enabled" />
                <div class="airtable-sync-toggle-switch"></div>
            </label>
        </td>
    </tr>
    <template x-if="config.scheduled_sync.enabled === true">
        <tr valign="top">
            <th scope="row">
                <label for="post_status"><?php _e( 'Recurrence', 'airtable-sync' ); ?></label>
            </th>
            <td>
                <select class="regular-text ltr" name="at-sync::scheduled_sync::recurrence" type="text" x-model="config.scheduled_sync.recurrence" x-init="config.scheduled_sync.recurrence = config.scheduled_sync.recurrence || $el.value;">
                    <?php foreach ( $schedules as $schedule ) : ?>
                        <option value="<?php echo esc_attr( $schedule['value'] ); ?>" <?php echo !$schedule['enabled'] ? 'disabled="disabled"' : ''; ?>><?php echo esc_html( $schedule['label'] ); ?></option>
                    <?php endforeach; ?>
                </select>
                <p class="description"><?php _e( 'We recommend <a href="https://developer.wordpress.org/plugins/cron/scheduling-wp-cron-events/" target="_blank">setting up WP-Cron</a> as a cron job for better performance.', 'airtable-sync' ); ?></p>
            </td>
        </tr>
    </template>
</table>
