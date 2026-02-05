<?php
class WCR_Admin_Dashboard {
    public function __construct() {
        add_action('admin_menu', [$this, 'add_admin_menu']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_assets']);
        add_action('wp_ajax_wcr_run_scan', [$this, 'ajax_run_scan']);
    }
    
    public function add_admin_menu() {
        add_menu_page(
            'Conflict Resolver',
            'Conflict Resolver',
            'manage_options',
            'wp-conflict-resolver',
            [$this, 'render_dashboard'],
            'dashicons-shield',
            80
        );
    }
    
    public function enqueue_assets($hook) {
        if ('toplevel_page_wp-conflict-resolver' !== $hook) return;
        
        wp_enqueue_style(
            'wcr-admin-css',
            WCR_PLUGIN_URL . 'assets/css/admin.css',
            [],
            WCR_VERSION
        );
        
        wp_enqueue_script(
            'wcr-admin-js',
            WCR_PLUGIN_URL . 'assets/js/admin.js',
            ['jquery'],
            WCR_VERSION,
            true
        );
        
        wp_localize_script(
            'wcr-admin-js',
            'wcr_vars',
            [
                'nonce' => wp_create_nonce('wcr_scan_nonce'),
                'ajax_url' => admin_url('admin-ajax.php'),
                'admin_url' => admin_url()
            ]
        );
    }
    
    public function render_dashboard() {
        include WCR_PLUGIN_DIR . 'admin/views/dashboard.php';
    }
    
    public function ajax_run_scan() {
        // Check Action Scheduler status first
        require_once WCR_PLUGIN_DIR . 'includes/class-as-conflict-resolver.php';
        
        if (!WCR_AS_Conflict_Resolver::is_healthy()) {
            wp_send_json_error([
                'code' => 'as_conflict_unresolved',
                'message' => 'Action Scheduler conflict detected',
                'actions' => [
                    'Update all plugins (especially WooCommerce)',
                    'Temporarily disable these plugins:',
                    '   - WPForms',
                    '   - Slider Revolution',
                    '   - WPBakery Page Builder',
                    'Contact support if issue persists'
                ]
            ], 409);
        }

        // Verify nonce and permissions
        check_ajax_referer('wcr_scan_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized', 403);
        }

        // Initialize scanner and run scan
        try {
            require_once WCR_PLUGIN_DIR . 'includes/class-scanner.php';
            $scanner = new WCR_Scanner();
            $results = $scanner->full_scan();
            
            wp_send_json_success([
                'conflicts' => $results,
                'stats' => $this->get_conflict_stats($results),
                'as_status' => 'healthy'
            ]);
        } catch (Exception $e) {
            wp_send_json_error([
                'code' => 'scanner_error',
                'message' => 'Scan failed: ' . $e->getMessage()
            ], 500);
        }
    }
    
    private function get_conflict_stats($conflicts) {
        // Your existing stats calculation code
        return [
            'active_plugins' => count(get_option('active_plugins')),
            'conflict_count' => count($conflicts),
            'last_scan' => current_time('mysql')
        ];
    }
}