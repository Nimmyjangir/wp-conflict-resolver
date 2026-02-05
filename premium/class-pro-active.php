<?php
class WCR_Pro_Active {
    public function __construct() {
        add_action('upgrader_process_complete', [$this, 'check_updates'], 10, 2);
        add_action('activated_plugin', [$this, 'check_activated_plugin'], 10, 2);
        add_action('deactivated_plugin', [$this, 'check_deactivated_plugin'], 10, 2);
    }
    
    public function check_updates($upgrader, $options) {
        if ($options['action'] !== 'update' || !in_array($options['type'], ['plugin', 'theme'])) {
            return;
        }
        
        $scanner = new WCR_Scanner();
        
        if ($options['type'] === 'plugin' && !empty($options['plugins'])) {
            foreach ($options['plugins'] as $plugin) {
                // Get conflicts for this specific plugin
                $conflicts = $scanner->scan_single_plugin($plugin);
                
                if (!empty($conflicts)) {
                    $this->notify_conflicts($conflicts, 'Plugin update: ' . $plugin);
                }
            }
        }
        
        if ($options['type'] === 'theme' && !empty($options['themes'])) {
            foreach ($options['themes'] as $theme) {
                // Get conflicts for this specific theme
                $conflicts = $scanner->scan_single_theme($theme);
                
                if (!empty($conflicts)) {
                    $this->notify_conflicts($conflicts, 'Theme update: ' . $theme);
                }
            }
        }
    }
    
    public function check_activated_plugin($plugin, $network_wide) {
        $scanner = new WCR_Scanner();
        $conflicts = $scanner->scan_single_plugin($plugin);
        
        if (!empty($conflicts)) {
            $this->notify_conflicts($conflicts, 'Plugin activation: ' . $plugin);
        }
    }
    
    public function check_deactivated_plugin($plugin, $network_wide) {
        global $wpdb;
        
        $wpdb->update(
            $wpdb->prefix . 'wcr_conflicts',
            ['status' => 'resolved', 'resolved_at' => current_time('mysql')],
            ['target_plugin' => $plugin, 'status' => 'unresolved']
        );
    }
    
    private function notify_conflicts($conflicts, $context) {
        // Send email notification
        $high_severity = array_filter($conflicts, function($c) {
        return $c['severity'] >= 3;
    });
    
    if (empty($high_severity)) return;
        $to = get_option('admin_email');
        $subject = 'Conflict Detected: ' . $context;
        $message = "The following conflicts were detected:\n\n";
        
        foreach ($conflicts as $conflict) {
            $message .= sprintf(
                "Type: %s\nSource: %s\nTarget: %s\nFile: %s\nDetails: %s\n\n",
                $conflict['type'],
                $conflict['source'],
                $conflict['target'],
                $conflict['file'] ?? 'N/A',
                $conflict['details']
            );
        }
        
        wp_mail($to, $subject, $message);
        
        // Also log to error log
        error_log('WCR Conflict Detected: ' . print_r($conflicts, true));
    }
}