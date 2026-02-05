<?php
if (!defined('ABSPATH')) exit;

class WCR_AS_Conflict_Resolver {
    private static $instance;
    
    public static function init() {
        if (!isset(self::$instance)) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        // Load before all other plugins (priority 0)
        add_action('plugins_loaded', [$this, 'early_load_action_scheduler'], 0);
        
        // Prevent other versions from loading
        add_action('plugins_loaded', [$this, 'prevent_conflicting_versions'], 1);
    }
    
    public function early_load_action_scheduler() {
        // Check if already loaded by another plugin
        if (defined('ACTION_SCHEDULER_LOADED') || class_exists('ActionScheduler')) {
            return;
        }
        
        // Try to load from common locations
        $locations = [
            WP_PLUGIN_DIR . '/woocommerce/packages/action-scheduler/action-scheduler.php',
            WP_PLUGIN_DIR . '/action-scheduler/action-scheduler.php',
            WP_CONTENT_DIR . '/plugins/action-scheduler/action-scheduler.php'
        ];
        
        foreach ($locations as $location) {
            if (file_exists($location)) {
                require_once $location;
                define('ACTION_SCHEDULER_LOADED', true);
                break;
            }
        }
    }
    
    public function prevent_conflicting_versions() {
        // Remove all other action scheduler loaders
        remove_all_filters('action_scheduler_loaded');
        
        // Prevent specific known versions from loading
        if (!function_exists('action_scheduler_register_3_dot_5_dot_4')) {
            function action_scheduler_register_3_dot_5_dot_4() {
                // No-op to prevent loading
            }
        }
        
        // Clear any already declared classes if possible
        if (function_exists('runkit7_class_remove') && class_exists('ActionScheduler')) {
            $classes = get_declared_classes();
            foreach ($classes as $class) {
                if (strpos($class, 'ActionScheduler') === 0) {
                    @runkit7_class_remove($class);
                }
            }
        }
    }
    
    public static function is_healthy() {
        return defined('ACTION_SCHEDULER_LOADED') && 
               class_exists('ActionScheduler') && 
               !class_exists('Action_Scheduler\Migration\Controller', false);
    }

    public function fix_cron_schedule() {
    // Only fix if Action Scheduler is healthy
    if (!self::is_healthy()) return;

    // Remove any broken schedules
    wp_clear_scheduled_hook('action_scheduler_run_queue');
    
    // Re-add with proper schedule
    if (!wp_next_scheduled('action_scheduler_run_queue')) {
        wp_schedule_event(
            time(),
            'every_minute',
            'action_scheduler_run_queue',
            ['WP Cron']
        );
    }
    
    // Ensure the schedule exists
    add_filter('cron_schedules', function($schedules) {
        if (!isset($schedules['every_minute'])) {
            $schedules['every_minute'] = [
                'interval' => 60,
                'display' => __('Every Minute')
            ];
        }
        return $schedules;
    });
}
}

// Initialize early
WCR_AS_Conflict_Resolver::init();