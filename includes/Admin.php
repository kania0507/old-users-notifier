<?php
namespace OldUsersNotifier;

if ( ! defined( 'ABSPATH' ) ) exit;

class Admin {

    const SLUG = 'old-users-notifier';

    public function init() {

        add_action( 'admin_menu', [ $this, 'menu' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'assets' ] );

        add_action( 'wp_ajax_oun_get_users', [ $this, 'ajax_get_users' ] );
    }

    public function menu() {

        add_menu_page(
            'Old Users Notifier',
            'Old Users Notifier',
            'manage_options',
            self::SLUG,
            [ $this, 'render' ],
            'dashicons-groups'
        );
    }

    public function render() {

        if ( ! current_user_can( 'manage_options' ) ) return;

        echo '<div class="wrap">';
        echo '<h1>Inactive Users</h1>';
        echo '<div id="oun-react-root"></div>';
        echo '</div>';
    }

    public function assets( $hook ) {

        if ( $hook !== 'toplevel_page_' . self::SLUG ) return;

        wp_enqueue_script(
            'oun-admin-js',
            OUN_URL . 'build/index.js',
            ['wp-element'],
            OUN_VERSION,
            true
        );

        wp_localize_script(
            'oun-admin-js',
            'OUN_DATA',
            [
                'ajax_url' => admin_url( 'admin-ajax.php' ),
                'nonce'    => wp_create_nonce( 'oun_nonce' ),
                'roles'    => $this->roles(),
            ]
        );
    }

    private function roles() {

        global $wp_roles;

        $roles = [];

        foreach ( $wp_roles->roles as $key => $role ) {
            $roles[] = [
                'key' => $key,
                'label' => $role['name']
            ];
        }

        return $roles;
    }

    public function ajax_get_users() {

        check_ajax_referer( 'oun_nonce', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error();
        }

        $days = isset($_POST['days']) ? absint($_POST['days']) : 180;
	$role = isset( $_POST['role'] )
    ? sanitize_text_field( wp_unslash( $_POST['role'] ) )
    : '';

	$order = isset( $_POST['order'] )
    ? sanitize_text_field( wp_unslash( $_POST['order'] ) )
    : '';

        $date_limit = gmdate(
            'Y-m-d H:i:s',
            time() - ($days * DAY_IN_SECONDS)
        );

        $args = [
            'meta_query' => [
                [
                    'key' => LoginTracker::META_KEY,
                    'value' => $date_limit,
                    'compare' => '<=',
                    'type' => 'DATETIME'
                ]
            ],
            'orderby' => 'meta_value',
            'order'   => $order
        ];

        if ( $role ) {
            $args['role__in'] = [$role];
        }

        $users = get_users( $args );

        $data = [];

        foreach ( $users as $user ) {
            $data[] = [
                'id' => $user->ID,
                'name' => $user->display_name,
                'email' => $user->user_email,
                'last_login' => get_user_meta($user->ID, LoginTracker::META_KEY, true)
            ];
        }

        wp_send_json_success( $data );
    }
}