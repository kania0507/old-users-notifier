<?php

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) exit;

delete_option( 'oun_inactive_days' );
delete_option( 'oun_target_role' );
delete_option( 'oun_migration_done' );
delete_transient( 'oun_inactive_user_ids' );

global $wpdb;

// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.NoCaching
$wpdb->delete(
    $wpdb->usermeta,
    [ 'meta_key' => '_oun_last_login' ],
    [ '%s' ]
);

$wpdb->delete(
    $wpdb->usermeta,
    [ 'meta_key' => '_oun_last_login_ip' ],
    [ '%s' ]
);

$wpdb->delete(
    $wpdb->usermeta,
    [ 'meta_key' => '_oun_flagged' ],
    [ '%s' ]
);