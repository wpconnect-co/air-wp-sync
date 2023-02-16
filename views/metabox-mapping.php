<?php

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
    die;
}
?>

<table class="form-table">
    <thead>
        <tr>
            <th>
                <span><?php esc_html_e( 'Airtable Field', 'air-wp-sync' ); ?></span>
                <span class="airwpsync-required" aria-hidden="true">*</span>
                <span class="screen-reader-text"><?php esc_html_e( '(required)', 'air-wp-sync' ); ?></span>
            </th>
            <th>
            <span><?php esc_html_e( 'Import As', 'air-wp-sync' ); ?></span>
                <span class="airwpsync-required" aria-hidden="true">*</span>
                <span class="screen-reader-text"><?php esc_html_e( '(required)', 'air-wp-sync' ); ?></span>
            </th>
            <th class="col-actions"></th>
        </tr>
    </thead>
    <tbody x-init="Sortable.create($el, {handle: '.btn-sort'})">
        <template x-if="config.mapping.length == 0">
            <tr>
                <td colspan="3">
                    <div class="no-mapping"><?php echo wp_kses( __( 'Click the <strong>+ Add Field</strong> button to create your first field.', 'air-wp-sync' ), array( 'strong' => array() ) ); ?></div>
                </td>
            </tr>
        </template>
        <template x-for="(field, index) in config.mapping" :key="index">
            <tr>
                <td>
                    <div class="airwpsync-field form-required">
                        <label>
                            <span><?php esc_html_e( 'Airtable Field', 'air-wp-sync' ); ?></span>
                            <span class="airwpsync-required" aria-hidden="true">*</span>
                            <span class="screen-reader-text"><?php esc_html_e( '(required)', 'air-wp-sync' ); ?></span>
                        </label>
                        <select name="airtable[]" x-model="field.airtable" class="regular-text ltr" :disabled="fields().length === 0 || loadingTables" @change="updateWordpressOption(field)">
                            <template x-show="!loadingTables" x-for="f in fields" :key="f.id">
                                <option :value="f.id" :selected="f.id === field.airtable" x-html="loadingTables ? '' : f.name"></option>
                            </template>
                        </select>
                    </div>
                    <?php do_action( 'airwpsync/metabox_mapping_airtable_after' ); ?>
                </td>
                <td>
                    <div class="airwpsync-field form-required">
                        <label>
                            <span><?php esc_html_e( 'Import As', 'air-wp-sync' ); ?></span>
                            <span class="airwpsync-required" aria-hidden="true">*</span>
                            <span class="screen-reader-text"><?php esc_html_e( '(required)', 'air-wp-sync' ); ?></span>
                        </label>
                        <select name="wordpress[]" x-model="field.wordpress" class="regular-text ltr">
                            <template x-for="group in getWordPressOptions(field.airtable)">
                                <optgroup :label="group.label">
                                    <template x-for="option in group.options">
                                        <option :value="option.value" :selected="option.value === field.wordpress" :disabled="!option.enabled" x-text="option.label"></option>
                                    </template>
                                </optgroup>
                            </template>
                        </select>
                    </div>
                    <?php do_action( 'airwpsync/metabox_mapping_wordpress_after' ); ?>
                </td>
                <td class="col-actions">
                    <button type="button" class="btn btn-sort dashicons-before dashicons-menu">
                        <span class="screen-reader-text"><?php esc_html_e( 'Sort', 'air-wp-sync' ); ?></span>
                    </button>
                    <button type="button" class="btn btn-remove" @click="removeMappingRow(index)">
                        <span class="btn-remove-close-icon" aria-hidden="true">&times;</span>
                        <span class="screen-reader-text"><?php esc_html_e( 'Remove', 'air-wp-sync' ); ?></span>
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
                <button type="button" class="button button-primary button-large" @click="addMappingRow()">
                    <span><?php esc_html_e( '+ Add Field', 'air-wp-sync' ); ?></span>
                </button>
            </td>
        </tr>
    </tfoot>
</table>
