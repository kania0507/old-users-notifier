<?php
namespace OldUsersNotifier;

if ( ! defined( 'ABSPATH' ) ) exit;

class LoginTracker {

    const META_KEY = '_oun_last_login';

    public function init() {
        add_action( 'wp_login', [ $this, 'track_login' ], 10, 2 );
    }

    public function track_login( $user_login, $user ) {

        if ( ! $user instanceof \WP_User ) return;

        update_user_meta(
            $user->ID,
            self::META_KEY,
            current_time( 'mysql' )
        );
    }
}