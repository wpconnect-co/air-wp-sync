<?php

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
    die;
}
?>

<table class="form-table">
    <tr valign="top">
        <th scope="row">
            <label for="post_type"><?php _e( 'Post Type', 'airtable-sync' ); ?></label>
        </th>
        <td>
            <select class="regular-text ltr" name="at-sync::post_type" x-model="config.post_type" x-init="config.post_type = config.post_type || $el.value;">
                <?php foreach ( $post_types as $post_type ) : ?>
                    <option value="<?php echo esc_attr( $post_type['value'] ); ?>" <?php echo !$post_type['enabled'] ? 'disabled="disabled"' : '' ?>><?php echo esc_html( $post_type['label'] ); ?></option>
                <?php endforeach; ?>
            </select>
        </td>
    </tr>
    <tr valign="top">
        <th scope="row">
            <label for="post_status"><?php _e( 'Post Status', 'airtable-sync' ); ?></label>
        </th>
        <td>
            <select class="regular-text ltr" name="at-sync::post_status" x-model="config.post_status" x-init="config.post_status = config.post_status || $el.value;">
                <?php foreach ( $post_stati as $post_status ) : ?>
                    <option value="<?php echo esc_attr( $post_status['value'] ); ?>" <?php echo !$post_status['enabled'] ? 'disabled="disabled"' : '' ?>><?php echo esc_html( $post_status['label'] ); ?></option>
                <?php endforeach; ?>
            </select>
        </td>
    </tr>
    <tr valign="top">
        <th scope="row">
            <label for="post_author"><?php _e( 'Post Author', 'airtable-sync' ); ?></label>
        </th>
        <td>
            <select class="regular-text ltr" name="at-sync::post_author" x-model="config.post_author" x-init="config.post_author = config.post_author || $el.value;">
                <?php foreach ( $post_authors as $post_author ) : ?>
                    <option value="<?php echo esc_attr( $post_author['value'] ); ?>" <?php echo !$post_author['enabled'] ? 'disabled="disabled"' : '' ?>><?php echo esc_html( $post_author['label'] ); ?></option>
                <?php endforeach; ?>post_author
            </select>
        </td>
    </tr>
    <tr valign="top">
        <th scope="row">
            <label for="sync_strategy">
                <span><?php _e( 'Sync Strategy', 'airtable-sync' ); ?></span>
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
</table>
