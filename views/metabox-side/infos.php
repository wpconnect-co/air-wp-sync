<h4><?php _e( 'Last Synced Status', 'airtable-sync' ); ?></h4>

<p class="<?php echo !empty( $status ) ? ( $status === 'success' ? 'dashicons-before dashicons-yes-alt' : 'dashicons-before dashicons-dismiss' ) : ''; ?>">
    <?php if ( $status === 'success' ) : ?>
        <?php _e( 'Successful!', 'airtable-sync' ); ?>
    <?php elseif ( $status === 'error' ) : ?>
        <?php _e( 'Error', 'airtable-sync' ); ?>
    <?php else: ?>
        --
    <?php endif; ?>
</p>

<?php if ( $status === 'error' && $last_error ) : ?>
    <p class="airtable-sync-last-error"><?php echo esc_html( $last_error ); ?></p>
<?php endif; ?>

<h4><?php _e( 'Last Synced On', 'airtable-sync' ); ?></h4>
<p>
    <?php if ( $last_updated ) : ?>
        <?php echo Airtable_Sync_Helpers::get_formatted_date_time( $last_updated ); ?>
    <?php else : ?>
        --
    <?php endif; ?>
</p>

<h4><?php _e( 'Scheduled Next Sync', 'airtable-sync' ); ?></h4>
<p>
    <?php if ( $next_sync ) : ?>
        <?php echo Airtable_Sync_Helpers::get_formatted_date_time( $next_sync ); ?>
    <?php else : ?>
        --
    <?php endif; ?>
</p>