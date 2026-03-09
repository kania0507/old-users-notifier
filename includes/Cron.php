<?php
namespace OldUsersNotifier;

if ( ! defined( 'ABSPATH' ) ) exit;

class Cron {

    const HOOK      = 'oun_daily_event';
    const TRANSIENT = 'oun_inactive_user_ids';

    public function init() {
        add_action( self::HOOK, [ $this, 'run' ] );
    }

    public function schedule() {

        if ( ! wp_next_scheduled( self::HOOK ) ) {
            wp_schedule_event( time(), 'daily', self::HOOK );
        }
    }

    public function run() {

        $inactive = $this->calculate_inactive_users();

        set_transient(
            self::TRANSIENT,
            $inactive,
            DAY_IN_SECONDS
        );

        $this->cleanup_empty_meta();
    }

    private function calculate_inactive_users() {

        $days = absint( get_option( 'oun_inactive_days', 180 ) );
        $role = sanitize_text_field( get_option( 'oun_target_role', '' ) );

        $date_limit = gmdate(
            'Y-m-d H:i:s',
            time() - ( $days * DAY_IN_SECONDS )
        );

        $args = [
            'fields' => ['ID','user_registered']
        ];

        if ( $role ) {
            $args['role__in'] = [$role];
        }

        $users = get_users($args);
        $inactive = [];

        foreach ( $users as $user ) {

            $last_login = get_user_meta(
                $user->ID,
                LoginTracker::META_KEY,
                true
            );

            $compare_date = $last_login ?: $user->user_registered;

            if ( $compare_date <= $date_limit ) {
                $inactive[] = (int) $user->ID;
            }
        }

        return $inactive;
    }

    private function cleanup_empty_meta() {

        global $wpdb;

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.NoCaching
	$wpdb->query(
    $wpdb->prepare(
        "DELETE FROM {$wpdb->usermeta}
         WHERE meta_key = %s
         AND meta_value = ''",
        LoginTracker::META_KEY
    )
);
    }

    public function get_cached() {

        $data = get_transient( self::TRANSIENT );

        if ( false === $data ) {
            $data = $this->calculate_inactive_users();
        }

        return $data;
    }
}