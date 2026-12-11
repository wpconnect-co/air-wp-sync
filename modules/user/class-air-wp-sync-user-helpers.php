<?php

namespace Air_WP_Sync_Free;

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * User Helper functions
 */
class Air_WP_Sync_User_Helpers {
	/**
	 * Connection post meta key. When set, the Administrator role is not blacklisted by default for this
	 * connection (connections that were already using it before version 2.9.6).
	 */
	const ALLOW_ADMIN_ROLE_META = '_airwpsync_allow_administrator_role';

	/**
	 * Get the roles that cannot be assigned, nor updated, by a user connection.
	 *
	 * @param Air_WP_Sync_Abstract_Importer|null $importer Connection, if known.
	 * @return string[] Role slugs.
	 */
	public static function get_role_blacklist( $importer = null ) {
		$blacklist = array( 'administrator' );

		// Connections already using the Administrator role before 2.9.6 keep working.
		if ( $importer && get_post_meta( $importer->infos()->get( 'id' ), self::ALLOW_ADMIN_ROLE_META, true ) ) {
			$blacklist = array();
		}

		/**
		 * Filters the roles that user connections cannot assign, nor update.
		 *
		 * A blacklisted role is never assigned to a user created or updated by a connection, and users who
		 * already have a blacklisted role are never updated nor deleted by a connection.
		 * Return an empty array to allow every role, for instance:
		 * `add_filter( 'airwpsync/user_role_blacklist', '__return_empty_array' );`
		 *
		 * @since 2.9.6
		 *
		 * @param string[]                           $blacklist Role slugs. Default `array( 'administrator' )`.
		 * @param Air_WP_Sync_Abstract_Importer|null $importer  Connection, or null when not available (e.g. new connection).
		 */
		$blacklist = apply_filters( 'airwpsync/user_role_blacklist', $blacklist, $importer );

		if ( ! is_array( $blacklist ) ) {
			return array();
		}

		return array_values( array_unique( array_map( 'strtolower', array_filter( array_map( 'trim', array_filter( $blacklist, 'is_string' ) ) ) ) ) );
	}

	/**
	 * Whether a role is blacklisted.
	 *
	 * @param string                             $role     Role slug.
	 * @param Air_WP_Sync_Abstract_Importer|null $importer Connection, if known.
	 * @return bool
	 */
	public static function is_role_blacklisted( $role, $importer = null ) {
		return is_string( $role ) && in_array( strtolower( trim( $role ) ), self::get_role_blacklist( $importer ), true );
	}

	/**
	 * Whether an existing user has at least one blacklisted role.
	 *
	 * @param int                                $user_id  User ID.
	 * @param Air_WP_Sync_Abstract_Importer|null $importer Connection, if known.
	 * @return bool
	 */
	public static function user_has_blacklisted_role( $user_id, $importer = null ) {
		$user = get_userdata( $user_id );
		if ( ! $user ) {
			return false;
		}
		return count( array_intersect( array_map( 'strtolower', (array) $user->roles ), self::get_role_blacklist( $importer ) ) ) > 0;
	}
}
