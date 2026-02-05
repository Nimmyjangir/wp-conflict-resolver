<?php
class WCR_Premium {
    private $license_key_option = 'wcr_license_key';
    private $license_valid_option = 'wcr_license_valid';
    private $license_server = 'https://your-license-server.com'; // Change this
    
     public function __construct() {
        $this->load_modules();
        
        // Only initialize license hooks if not in forced premium mode
        if (!defined('WCR_FORCE_PREMIUM') || !WCR_FORCE_PREMIUM) {
            $this->init_license_hooks();
        }
    }
    
    private function load_modules() {
        require_once WCR_PLUGIN_DIR . 'premium/class-sandbox.php';
        require_once WCR_PLUGIN_DIR . 'premium/class-auto-fixer.php';
        require_once WCR_PLUGIN_DIR . 'premium/class-pro-active.php';
        
        new WCR_Sandbox();
        new WCR_Auto_Fixer();
        new WCR_Pro_Active();
        
        // Add premium admin notices
        if (WCR_FORCE_PREMIUM) {
            add_action('admin_notices', [$this, 'show_test_mode_notice']);
        }
    }
    
    public function show_test_mode_notice() {
        echo '<div class="notice notice-warning">';
        echo '<p><strong>WP Conflict Resolver is in TEST MODE</strong>. Premium features are enabled without license validation.</p>';
        echo '</div>';
    }
    
    private function init_license_hooks() {
        add_action('admin_init', [$this, 'check_license']);
        add_action('wp_ajax_wcr_validate_license', [$this, 'ajax_validate_license']);
    }
    
    public function check_license() {
        $license_key = get_option($this->license_key_option);
        
        if (!$license_key) {
            update_option($this->license_valid_option, false);
            return false;
        }
        
        // Check if license is still valid (once per day)
        $last_check = get_option('wcr_license_last_check', 0);
        if (time() - $last_check < DAY_IN_SECONDS) {
            return get_option($this->license_valid_option, false);
        }
        
        $valid = $this->validate_license_with_server($license_key);
        update_option($this->license_valid_option, $valid);
        update_option('wcr_license_last_check', time());
        
        return $valid;
    }
    
    public function ajax_validate_license() {
        check_ajax_referer('wcr_license_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized', 403);
        }
        
        $license_key = isset($_POST['license_key']) ? sanitize_text_field($_POST['license_key']) : '';
        
        if (empty($license_key)) {
            wp_send_json_error('License key is required', 400);
        }
        
        $valid = $this->validate_license_with_server($license_key);
        
        if ($valid) {
            update_option($this->license_key_option, $license_key);
            update_option($this->license_valid_option, true);
            wp_send_json_success('License validated successfully');
        } else {
            update_option($this->license_valid_option, false);
            wp_send_json_error('Invalid license key', 400);
        }
    }
    
    private function validate_license_with_server($license_key) {
        // In production, you would make an API call to your license server
        // For testing, you can use a simple validation pattern
        return preg_match('/^WCR-\d{4}-\d{4}-\d{4}$/', $license_key);
        
        /*
        // Example of real API call:
        $response = wp_remote_post($this->license_server . '/validate', [
            'body' => [
                'license_key' => $license_key,
                'domain' => home_url()
            ]
        ]);
        
        if (is_wp_error($response)) {
            return false;
        }
        
        $body = json_decode(wp_remote_retrieve_body($response), true);
        return isset($body['valid']) && $body['valid'];
        */
    }
}