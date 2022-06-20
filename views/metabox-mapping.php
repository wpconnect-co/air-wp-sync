<?php

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
    die;
}
?>

<table class="form-table">
    <thead>
        <tr>
            <th><?php _e( 'Airtable Field', 'airtable-sync' ); ?></th>
            <th><?php _e( 'Import As', 'airtable-sync' ); ?></th>
            <th class="col-actions"></th>
        </tr>
    </thead>
    <tbody>
        <template x-if="config.mapping.length == 0">
            <tr>
                <td colspan="3">
                    <div class="no-mapping"><?php _e( 'Click the <strong>+ Add Field</strong> button to create your first field.', 'airtable-sync' ); ?></div>
                </td>
            </tr>
        </template>
        <template x-for="(field, index) in config.mapping" :key="index">
            <tr>
                <td>
                    <div class="airtable-sync-field form-required">
                        <label><?php _e( 'Airtable Field', 'airtable-sync' ); ?></label>
                        <input x-model="field.airtable" type="text" name="airtable[]" class="regular-text ltr">
                    </div>
                    <div class="airtable-sync-field">
                        <label><input type="checkbox" x-model="field.markdown"> <?php _e( 'Convert rich text formatting', 'airtable-sync' ); ?></label>
                    </div>
                </td>
                <td>
                    <div class="airtable-sync-field">
                        <label><?php _e( 'Import As', 'airtable-sync' ); ?></label>
                        <select x-model="field.wordpress" type="text" name="wordpress[]" class="regular-text ltr">
                            <?php foreach( $wp_fields as $optgroup ) : ?>
                                <optgroup label="<?php echo esc_attr( $optgroup['label'] ); ?>">
                                    <?php foreach( $optgroup['options'] as $option ) : ?>
                                        <option value="<?php echo esc_attr( $option['value'] ); ?>" <?php echo !$option['enabled'] ? 'disabled="disabled"' : '' ?>><?php echo esc_attr( $option['label'] ); ?></option>
                                    <?php endforeach; ?>
                                </optgroup>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php do_action( 'airtable_sync_metabox_mapping_wordpress_after' ); ?>
                </td>
                <td class="col-actions">
                    <button type="button" class="btn btn-remove" @click="removeField(index)">
                        <span class="btn-remove-close-icon" aria-hidden="true">&times;</span>
                        <span class="screen-reader-text"><?php _e( 'Remove', 'airtable-sync' ); ?></span>
                    </button>
                </td>
            </tr>
            <tr class="options">
                <?php do_action( 'airtable_sync_metabox_mapping_after' ); ?>
            </tr>
        </template>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="3">
                <button type="button" class="button button-primary button-large" @click="addNewField()">
                    <span><?php _e( '+ Add Field', 'airtable-sync' ); ?></span>
                </button>
            </td>
        </tr>
    </tfoot>
</table>
