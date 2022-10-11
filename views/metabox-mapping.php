<?php

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
    die;
}
?>

<table class="form-table">
    <thead>
        <tr>
            <th><?php _e( 'Airtable Field', 'air-wp-sync' ); ?></th>
            <th><?php _e( 'Import As', 'air-wp-sync' ); ?></th>
            <th class="col-actions"></th>
        </tr>
    </thead>
    <tbody>
        <template x-if="config.mapping.length == 0">
            <tr>
                <td colspan="3">
                    <div class="no-mapping"><?php _e( 'Click the <strong>+ Add Field</strong> button to create your first field.', 'air-wp-sync' ); ?></div>
                </td>
            </tr>
        </template>
        <template x-for="(field, index) in config.mapping" :key="index">
            <tr>
                <td>
                    <div class="air-wp-sync-field form-required">
                        <label><?php _e( 'Airtable Field', 'air-wp-sync' ); ?></label>
                        <input x-model="field.airtable" type="text" name="airtable[]" class="regular-text ltr">
                    </div>
                    <div class="air-wp-sync-field">
                        <label><input type="checkbox" x-model="field.markdown"> <?php _e( 'Convert Airtable rich text formatting', 'air-wp-sync' ); ?></label>
                    </div>
                </td>
                <td>
                    <div class="air-wp-sync-field">
                        <label><?php _e( 'Import As', 'air-wp-sync' ); ?></label>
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
                    <?php do_action( 'airwpsync/metabox_mapping_wordpress_after' ); ?>
                </td>
                <td class="col-actions">
                    <button type="button" class="btn btn-remove" @click="removeField(index)">
                        <span class="btn-remove-close-icon" aria-hidden="true">&times;</span>
                        <span class="screen-reader-text"><?php _e( 'Remove', 'air-wp-sync' ); ?></span>
                    </button>
                </td>
            </tr>
            <tr class="options">
                <?php do_action( 'airwpsync/metabox_mapping_after' ); ?>
            </tr>
        </template>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="3">
                <button type="button" class="button button-primary button-large" @click="addNewField()">
                    <span><?php _e( '+ Add Field', 'air-wp-sync' ); ?></span>
                </button>
            </td>
        </tr>
    </tfoot>
</table>
