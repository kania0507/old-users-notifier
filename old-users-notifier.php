<?php
/**
 * Plugin Name: Old Users Notifier
 * Description: Detect inactive users securely based on last login or registration date.
 * Version: 1.2.0
 * Author: kania0507
 * Text Domain: old-users-notifier
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'OUN_VERSION', '1.2.0' );
define( 'OUN_PATH', plugin_dir_path( __FILE__ ) );
define( 'OUN_URL', plugin_dir_url( __FILE__ ) );

require_once OUN_PATH . 'includes/LoginTracker.php';
require_once OUN_PATH . 'includes/Migrator.php';
require_once OUN_PATH . 'includes/Admin.php';
require_once OUN_PATH . 'includes/Cron.php';

register_activation_hook( __FILE__, function() {

    ( new OldUsersNotifier\Migrator() )->run_initial_migration();
    ( new OldUsersNotifier\Cron() )->schedule();

});

register_deactivation_hook( __FILE__, function() {
    wp_clear_scheduled_hook( OldUsersNotifier\Cron::HOOK );
});

add_action( 'plugins_loaded', function() {

    load_plugin_textdomain(
        'old-users-notifier',
        false,
        dirname( plugin_basename( __FILE__ ) ) . '/languages'
    );

    ( new OldUsersNotifier\LoginTracker() )->init();
    ( new OldUsersNotifier\Admin() )->init();
    ( new OldUsersNotifier\Cron() )->init();
});