<?php

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
    die;
}
?>

<table class="form-table">
    <?php wp_nonce_field( 'air-wp-sync-ajax', 'air-wp-sync-ajax-nonce' ); ?>
    <tr valign="top">
        <th scope="row">
            <label for="api_key">
                <span><?php esc_html_e( 'Access Token', 'air-wp-sync' ); ?></span>
                <span class="airwpsync-required" aria-hidden="true">*</span>
                <span class="screen-reader-text"><?php esc_html_e( '(required)', 'air-wp-sync' ); ?></span>
                <span class="airwpsync-tooltip" aria-label="<?php echo esc_attr__('Create your access token from <a href="https://airtable.com/create/tokens" target="_blank">https://airtable.com/create/tokens</a>', 'air-wp-sync') ?>">?</span>
            </label>
        </th>
        <td>
            <div :class="'airwpsync-field form-required ' + getValidationCssClass('apiKey')">
                <input class="regular-text ltr" name="api_key" type="text" x-model="config.api_key" @blur="loadAirtableBases" />
                <p x-show="validation.apiKey && !validation.apiKey.valid" x-html="validation.apiKey && validation.apiKey.message"></p>
            </div>
        </td>
    </tr>
    <tr valign="top">
        <th scope="row">
            <label for="app_id">
                <span><?php esc_html_e( 'Base', 'air-wp-sync' ); ?></span>
                <span class="airwpsync-required" aria-hidden="true">*</span>
                <span class="screen-reader-text"><?php esc_html_e( '(required)', 'air-wp-sync' ); ?></span>
            </label>
        </th>
        <td>
            <div class="airwpsync-field form-required">
                <select name="app_id" x-cloak x-model="config.app_id" class="regular-text ltr" @change="loadAirtableTables" :disabled="bases.length === 0 || loadingBases">
                    <template x-show="!loadingBases" x-for="base in bases" :key="base.id">
                        <option :value="base.id" :selected="base.id === config.app_id" x-html="loadingBases ? '' : base.name"></option>
                    </template>
                </select>
            </div>
        </td>
    </tr>

    <tr valign="top">
        <th scope="row">
            <label for="table">
                <span><?php esc_html_e( 'Table', 'air-wp-sync' ); ?></span>
                <span class="airwpsync-required" aria-hidden="true">*</span>
                <span class="screen-reader-text"><?php esc_html_e( '(required)', 'air-wp-sync' ); ?></span>
            </label>
        </th>
        <td>
            <div class="airwpsync-field form-required">
                <select name="table" x-cloak x-model="config.table" class="regular-text ltr" :disabled="tables.length === 0 || loadingTables" @change="onTableChange">
                    <template x-show="!loadingTables" x-for="table in tables" :key="table.id">
                        <option :value="table.id" :selected="table.id === config.table" x-html="loadingTables ? '' : table.name"></option>
                    </template>
                </select>
            </div>
        </td>
    </tr>
    <tr valign="top">
        <th scope="row">
            <label for="view">
                <span><?php esc_html_e( 'View', 'air-wp-sync' ); ?></span>
            </label>
        </th>
        <td>
            <div class="airwpsync-field">
                <select name="view" x-cloak x-model="config.view" class="regular-text ltr" :disabled="loadingTables" @change="checkFormulaFilter">
                    <option value="" x-text="!loadingTables ? 'No View (all records)' : ''"></option>
                    <template x-show="!loadingTables" x-for="view in views" :key="view.id">
                        <option :value="view.id" :selected="view.id === config.view" x-html="loadingTables ? '' : view.name"></option>
                    </template>
                </select>
            </div>
        </td>
    </tr>

    <tr valign="top">
        <th scope="row">
            <label for="formula_filter">
                <span><?php esc_html_e( 'Filter By Formula', 'air-wp-sync' ); ?></span>
                <span class="airwpsync-tooltip" aria-label="<?php echo esc_attr__('Optionally enter an airtable formula used to filter records. The formula will be evaluated for each record, and if the result is not 0, false, "", NaN, [], or #Error! the record will be imported. We recommend testing your formula in the Formula field UI before using it.', 'air-wp-sync') ?>">?</span>
            </label>
        </th>
        <td>
            <div :class="'airwpsync-field ' + getValidationCssClass('formulaFilter')">
                <input class="regular-text ltr" name="formula_filter" type="text" x-model="config.formula_filter" @blur="checkFormulaFilter" />
                <p x-show="validation.formulaFilter && !validation.formulaFilter.valid" x-text="validation.formulaFilter && validation.formulaFilter.message"></p>
            </div>
        </td>
    </tr>
</table>
<input type="hidden" name="content" :value="JSON.stringify(config)"/>
