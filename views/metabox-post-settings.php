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
            <select class="regular-text ltr" name="at-sync::post_type" type="text" x-model="config.post_type" x-init="config.post_type = config.post_type || $el.value;">
                <?php foreach ( $post_types as $post_type ) : ?>
                    <option value="<?php echo esc_attr( $post_type->name ); ?>"><?php echo esc_html( $post_type->labels->singular_name ); ?></option>
                <?php endforeach; ?>
            </select>
        </td>
    </tr>
    <tr valign="top">
        <th scope="row">
            <label for="post_status"><?php _e( 'Post Status', 'airtable-sync' ); ?></label>
        </th>
        <td>
            <select class="regular-text ltr" name="at-sync::post_status" type="text" x-model="config.post_status" x-init="config.post_status = config.post_status || $el.value;">
                <?php foreach ( $post_stati as $post_status ) : ?>
                    <option value="<?php echo esc_attr( $post_status->name ); ?>"><?php echo esc_html( $post_status->label ); ?></option>
                <?php endforeach; ?>
            </select>
        </td>
    </tr>
    <tr valign="top">
        <th scope="row">
            <label for="post_author"><?php _e( 'Post Author', 'airtable-sync' ); ?></label>
        </th>
        <td>
            <select class="regular-text ltr" name="at-sync::post_author" type="text" x-model="config.post_author" x-init="config.post_author = config.post_author || $el.value;">
                <?php foreach ( $post_authors as $post_author ) : ?>
                    <option value="<?php echo esc_attr( $post_author->ID ); ?>"><?php echo esc_html( $post_author->display_name ); ?></option>
                <?php endforeach; ?>
            </select>
        </td>
    </tr>
</table>
