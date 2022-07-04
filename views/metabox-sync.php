<?php

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
    die;
}
?>

<table class="form-table">
    <tr valign="top">
        <th scope="row">
            <label for="sync_strategy">
                <span><?php _e( 'Strategy', 'airtable-sync' ); ?></span>
                <span class="atsync-tooltip" aria-label="<?php echo esc_attr__('Select the method to synchronize your Airtable content with WordPress.<br><br><strong>Add:</strong> only adds new content.<br><br><strong>Add & Update:</strong> same + updates content from modified records.<br><br><strong>Add, Update & Delete:</strong> same + deletes content that is no longer in Airtable.', 'airtable-sync') ?>">?</span>
            </label>
        </th>
        <td>
            <select class="regular-text ltr" name="at-sync::sync_strategy" x-model="config.sync_strategy" x-init="config.sync_strategy = config.sync_strategy || $el.value;">
            <?php foreach ( $sync_strategies as $value => $label ) : ?>
                <option value="<?php echo esc_attr(  $value ); ?>"><?php echo esc_html($label ); ?></option>
            <?php endforeach; ?>
            </select>
        </td>
    </tr>
    <tr valign="top">
        <th scope="row">
            <label for="sync_type"><?php _e( 'Trigger', 'airtable-sync' ); ?></label>
        </th>
        <td>
            <fieldset class="airtable-sync-radiogroup">
                <label>
                    <input name="at-sync::scheduled_sync::type" type="radio" value="manual" x-model="config.scheduled_sync.type" />
                    <span><?php _e( 'Manual only', 'airtable-sync' ); ?></span>
                    <span class="atsync-tooltip" aria-label="<?php echo esc_attr__('Disables automatic synchronization of your Airtable content. You can still do it manually by clicking on the \'Sync Now\' button in the side panel.', 'airtable-sync') ?>">?</span>
                </label>
                <label>
                    <input name="at-sync::scheduled_sync::type" type="radio" value="cron" x-model="config.scheduled_sync.type" />
                    <span><?php _e( 'Recurring', 'airtable-sync' ); ?></span>
                    <span class="atsync-tooltip" aria-label="<?php echo esc_attr__('Enables recurring synchronization of your Airtable content. Choose a frequency and it will take effect from the date and time the connection is updated.', 'airtable-sync') ?>">?</span>
                </label>

                <template x-if="config.scheduled_sync.type === 'cron'">
                    <div class="airtable-sync-field">
                        <label for="recurrence"><?php _e( 'Recurrence', 'airtable-sync' ); ?></label>
                        <select class="regular-text ltr" name="at-sync::scheduled_sync::recurrence" type="text" x-model="config.scheduled_sync.recurrence" x-init="config.scheduled_sync.recurrence = config.scheduled_sync.recurrence || $el.value;">
                            <?php foreach ( $schedules as $schedule ) : ?>
                                <option value="<?php echo esc_attr( $schedule['value'] ); ?>" <?php echo !$schedule['enabled'] ? 'disabled="disabled"' : ''; ?>><?php echo esc_html( $schedule['label'] ); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <p class="description"><?php _e( 'We recommend <a href="https://developer.wordpress.org/plugins/cron/scheduling-wp-cron-events/" target="_blank">setting up WP-Cron</a> as a cron job for better performance.', 'airtable-sync' ); ?></p>
                    </div>
                </template>
                <label style="color: #aaa;">
                    <input name="at-sync::scheduled_sync::type" type="radio" disabled="disabled" />
                    <span><?php _e( 'Instant (Pro version, coming soon)', 'airtable-sync' ); ?></span>
                    <span class="atsync-tooltip" aria-label="<?php echo esc_attr__('Enables instant synchronization of your Airtable content. Using Airtable webhooks, choose your own trigger and the connection will be updated as soon as the chosen event occurs.', 'airtable-sync') ?>">?</span>
                </label>
            </fieldset>
        </td>
    </tr>
</table>
