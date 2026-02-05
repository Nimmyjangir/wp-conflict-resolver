<?php
class WCR_Action_Scheduler_Fixer {
    public static function fix() {
        // 1. First try to clean up existing conflicts
        self::unload_conflicting_versions();
        
        // 2. Force load WooCommerce's version
        if (!defined('ACTION_SCHEDULER_LOADED') && 
            file_exists(WP_PLUGIN_DIR . '/woocommerce/packages/action-scheduler/action-scheduler.php')) {
            
            require_once WP_PLUGIN_DIR . '/woocommerce/packages/action-scheduler/action-scheduler.php';
            define('ACTION_SCHEDULER_LOADED', true);
            return true;
        }
        
        // 3. If still not loaded properly, take more aggressive measures
        if (class_exists('ActionScheduler') && !defined('ACTION_SCHEDULER_LOADED')) {
            // This indicates another plugin forcibly loaded their version
            // We'll need to unload it and reload the correct version
            
            // Get all declared classes
            $classes = get_declared_classes();
            foreach ($classes as $class) {
                if (strpos($class, 'ActionScheduler') === 0) {
                    // Force unset the class
                    $reflector = new ReflectionClass($class);
                    if ($reflector->isUserDefined()) {
                        spl_autoload_unregister([$class, 'autoload']);
                        runkit7_class_remove($class);
                    }
                }
            }
            
            // Now load WC's version
            require_once WP_PLUGIN_DIR . '/woocommerce/packages/action-scheduler/action-scheduler.php';
            define('ACTION_SCHEDULER_LOADED', true);
            return true;
        }
        
        return false;
    }
    
    private static function unload_conflicting_versions() {
        // Unregister other versions' autoloaders
        // spl_autoload_unregister('action_scheduler_register_3_dot_5_dot_4');
        // spl_autoload_unregister('action_scheduler_register_2_dot_1_dot_0');
        
        // Clear any scheduled actions from other versions
        remove_all_actions('action_scheduler_pre_init');
        remove_all_actions('action_scheduler_after_execute');
        remove_all_actions('action_scheduler_after_process_queue');
    }
}