<?php
namespace OldUsersNotifier;

if ( ! defined( 'ABSPATH' ) ) exit;

class Migrator {

    public function run_initial_migration() {

        if ( get_option( 'oun_migration_done' ) ) return;

        $users = get_users([
            'fields' => ['ID','user_registered']
        ]);

        foreach ( $users as $user ) {

            if ( ! get_user_meta( $user->ID, LoginTracker::META_KEY, true ) ) {

                update_user_meta(
                    $user->ID,
                    LoginTracker::META_KEY,
                    sanitize_text_field( $user->user_registered )
                );
            }
        }

        update_option( 'oun_migration_done', 1 );
    }
}