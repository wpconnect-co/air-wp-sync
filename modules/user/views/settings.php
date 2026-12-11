<?php

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}
?>

<table class="form-table">
	<tr valign="top">
		<th scope="row">
			<label for="test"><?php esc_html_e( 'Default role', 'air-wp-sync' ); ?></label>
		</th>
		<td>
			
			<select class="regular-text ltr" name="airwpsync::default_role" x-model="config.default_role" x-init="config.default_role = config.default_role || $el.value;">
				<?php foreach ( $roles as $role_slug => $role_details ) : ?>
					<?php $role_disabled = in_array( strtolower( $role_slug ), $role_blacklist, true ); ?>
					<option value="<?php echo esc_attr( $role_slug ); ?>" <?php selected( ! $role_disabled && get_option( 'default_role' ) === $role_slug ); ?> <?php disabled( $role_disabled ); ?>><?php echo esc_html( translate_user_role( $role_details['name'] ) ); ?></option>
				<?php endforeach; ?>
			</select>
			<?php if ( in_array( 'administrator', $role_blacklist, true ) ) : ?>
				<p class="description">
					<?php
					echo wp_kses(
						sprintf(
							/* translators: %s: name of a WordPress filter, wrapped in a <code> tag. */
							__( 'Since version 2.9.6, users can no longer be created or updated with the Administrator role. To allow it, use the %s filter.', 'air-wp-sync' ),
							'<code>airwpsync/user_role_blacklist</code>'
						),
						array( 'code' => array() )
					);
					?>
				</p>
			<?php endif; ?>
		</td>
	</tr>
	<?php
		$languages = get_available_languages();
	if ( $languages ) :
		?>
			<tr valign="top">
				<th scope="row">
					<label for="test"><?php esc_html_e( 'Language', 'air-wp-sync' ); ?></label>
				</th>
				<td>                    
					<?php
					echo str_replace(
						'<select name=',
						'<select class="regular-text ltr" x-model="config.default_locale" x-init="config.default_locale = config.default_locale || $el.value;" name=',
						wp_dropdown_languages(
							array(
								'name'                     => 'airwpsync::default_locale',
								'id'                       => 'airwpsync_default_locale',
								'selected'                 => 'site-default',
								'languages'                => $languages,
								'show_available_translations' => false,
								'show_option_site_default' => true,
								'echo'                     => 0,
							)
						)
					)
					?>
				</td>
			</tr>
	<?php endif; ?>
	<tr valign="top">
		<th scope="row"><?php esc_html_e( 'Send User Notification', 'air-wp-sync' ); ?></th>
		<td>
			<input type="checkbox" name="airwpsync::send_user_notification" id="send_user_notification" x-model="config.send_user_notification" value="1" />
			<label for="send_user_notification"><?php esc_html_e( 'Send the new user an email about their account.', 'air-wp-sync' ); ?></label>
		</td>
	</tr>
</table>
