<?php
namespace OldUsersNotifier;

if ( ! defined( 'ABSPATH' ) ) exit;

class BulkActions {

    public function init() {

        add_filter( 'bulk_actions-users', [ $this, 'register' ] );
        add_filter( 'handle_bulk_actions-users', [ $this, 'handle' ], 10, 3 );
    }

    public function register( $actions ) {

        $actions['oun_mark_inactive'] = 'Mark as Inactive';
        $actions['oun_send_email']    = 'Send Reminder Email';

        return $actions;
    }

    public function handle( $redirect, $action, $user_ids ) {

        if ( ! current_user_can( 'edit_users' ) ) {
            return $redirect;
        }

        if ( $action === 'oun_mark_inactive' ) {

            foreach ( $user_ids as $id ) {
                update_user_meta( $id, '_oun_flagged', 1 );
            }
        }

        if ( $action === 'oun_send_email' ) {

            foreach ( $user_ids as $id ) {

                $user = get_userdata( $id );
                if ( ! $user ) continue;

                wp_mail(
                    $user->user_email,
                    'We miss you!',
                    'You have been inactive on our website.'
                );
            }
        }

        return $redirect;
    }
}