<?php
/**
 * Plugin Name: WP Conflict Resolver
 * Description: Detect and resolve WordPress plugin/theme conflicts automatically
 * Version: 1.0.0
 * Author: Your Name
 * License: GPLv2 or later
 */
// Add this at the VERY TOP of your file (before any other code)

defined('ABSPATH') or die('Direct access not allowed');

// Then proceed with your normal plugin code

// Define plugin constants
define('WCR_VERSION', '1.0.0');
define('WCR_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('WCR_PLUGIN_URL', plugin_dir_url(__FILE__));

// Load required files
require_once WCR_PLUGIN_DIR . 'includes/class-scanner.php';
require_once WCR_PLUGIN_DIR . 'includes/class-conflict-db.php';
require_once WCR_PLUGIN_DIR . 'includes/class-fixer.php';
require_once WCR_PLUGIN_DIR . 'includes/helpers.php';
// Load conflict resolver before anything else
require_once WCR_PLUGIN_DIR . 'includes/class-as-conflict-resolver.php';
// After initializing the conflict resolver
add_action('init', function() {
    $resolver = WCR_AS_Conflict_Resolver::init();
    $resolver->fix_cron_schedule();
});

// Load admin functionality
if (is_admin()) {
    require_once WCR_PLUGIN_DIR . 'admin/class-admin-dashboard.php';
    new WCR_Admin_Dashboard();
}
// Manually enable premium features (remove this in production)
if (!defined('WCR_FORCE_PREMIUM')) {
    define('WCR_FORCE_PREMIUM', true);
}

// Load premium features if license valid or forced
if ((file_exists(WCR_PLUGIN_DIR . 'premium/class-premium.php') && 
    (get_option('wcr_license_valid') || WCR_FORCE_PREMIUM))) {
    require_once WCR_PLUGIN_DIR . 'premium/class-premium.php';
    new WCR_Premium();
    
    // Force license to be valid
    if (WCR_FORCE_PREMIUM) {
        update_option('wcr_license_valid', true);
        update_option('wcr_license_key', 'WCR-TEST-LICENSE-CODE');
    }
}


// Activation/deactivation hooks
register_activation_hook(__FILE__, 'wcr_activate');
register_deactivation_hook(__FILE__, 'wcr_deactivate');

function wcr_activate() {
    // Setup default options
    update_option('wcr_scan_schedule', 'weekly');
    update_option('wcr_last_scan', 0);
    
    // Create conflict log table
    global $wpdb;
    $table_name = $wpdb->prefix . 'wcr_conflicts';
    
    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        conflict_type varchar(100) NOT NULL,
        source_plugin varchar(100) NOT NULL,
        target_plugin varchar(100) NOT NULL,
        file_path varchar(255),
        line_number int,
        conflict_details text NOT NULL,
        severity tinyint(1) DEFAULT 2,
        status varchar(20) DEFAULT 'unresolved',
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        resolved_at datetime,
        PRIMARY KEY  (id)
    )";
    
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}

function wcr_deactivate() {
    // Clear scheduled scans
    wp_clear_scheduled_hook('wcr_daily_scan');
}

// Temporarily add this to your theme's functions.php
// add_action('admin_init', function() {
//     echo '<pre>';
//     print_r(get_option('active_plugins'));
//     echo '</pre>';
// });

add_action('wp_ajax_wcr_fix_scheduler', function() {
    check_ajax_referer('wcr_scan_nonce', 'nonce');
    
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Unauthorized', 403);
    }
    
    try {
        $result = WCR_Fixer::fix_action_scheduler_conflict();
        wp_send_json_success($result);
    } catch (Exception $e) {
        wp_send_json_error($e->getMessage(), 500);
    }
});