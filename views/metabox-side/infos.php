<h4><?php _e( 'Last Synced Status', 'airwpsync' ); ?></h4>

<p class="<?php echo !empty( $status ) ? ( $status === 'success' ? 'dashicons-before dashicons-yes-alt' : 'dashicons-before dashicons-dismiss' ) : ''; ?>">
    <?php if ( $status === 'success' ) : ?>
        <?php _e( 'Successful!', 'airwpsync' ); ?>
    <?php elseif ( $status === 'error' ) : ?>
        <?php _e( 'Error', 'airwpsync' ); ?>
    <?php else: ?>
        --
    <?php endif; ?>
</p>

<?php if ( $status === 'error' && $last_error ) : ?>
    <p class="air-wp-sync-last-error"><?php echo esc_html( $last_error ); ?></p>
<?php endif; ?>

<h4><?php _e( 'Last Synced On', 'airwpsync' ); ?></h4>
<p>
    <?php if ( $last_updated ) : ?>
        <?php echo Air_WP_Sync_Helpers::get_formatted_date_time( $last_updated ); ?>
    <?php else : ?>
        --
    <?php endif; ?>
</p>
<template x-if="config.scheduled_sync.type === 'cron'">
    <div>
        <h4><?php _e( 'Scheduled Next Sync', 'airwpsync' ); ?></h4>
        <p>
            <?php if ( $next_sync ) : ?>
                <?php echo Air_WP_Sync_Helpers::get_formatted_date_time( $next_sync ); ?>
            <?php else : ?>
                --
            <?php endif; ?>
        </p>
    </div>
</template>