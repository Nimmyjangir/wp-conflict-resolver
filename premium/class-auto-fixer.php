<?php
class WCR_Auto_Fixer {
    public function __construct() {
        add_action('wp_ajax_wcr_auto_fix', [$this, 'handle_auto_fix']);
    }
    
    public function handle_auto_fix() {
        check_ajax_referer('wcr_fix_nonce', 'nonce');
        
        if (!current_user_can('manage_options') || !get_option('wcr_license_valid')) {
            wp_send_json_error('Unauthorized or license invalid', 403);
        }
        
        $conflict_id = isset($_POST['conflict_id']) ? absint($_POST['conflict_id']) : 0;
        $strategy = isset($_POST['strategy']) ? sanitize_text_field($_POST['strategy']) : 'auto';
        
        if (!$conflict_id) {
            wp_send_json_error('Invalid conflict ID', 400);
        }
        
        $result = WCR_Fixer::fix_conflict($conflict_id, $strategy);
        
        if ($result) {
            wp_send_json_success([
                'message' => 'Conflict resolved successfully',
                'data' => $result
            ]);
        } else {
            wp_send_json_error('Unable to resolve conflict automatically', 500);
        }
    }
    
    public function advanced_analysis($conflict_data) {
        // Use local AI model for advanced analysis
        $local_ai = new WCR_Local_AI();
        return $local_ai->analyze_conflict($conflict_data);
    }
}