<?php
class WCR_Conflict_DB {
    private static $instance;
    private $conflict_patterns = [];
    
    private function __construct() {
        $this->load_patterns();
    }
    
    public static function get_instance() {
        if (!isset(self::$instance)) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function load_patterns() {
        // Load built-in patterns
        $this->conflict_patterns = [
            'function_exists' => [
                'pattern' => '/function_exists\s*\(\s*[\'\"]([^\'\"]+)[\'\"]\s*\)/',
                'solution' => 'Wrap function in function_exists check or rename',
                'severity' => 2
            ],
            'class_exists' => [
                'pattern' => '/class_exists\s*\(\s*[\'\"]([^\'\"]+)[\'\"]\s*\)/',
                'solution' => 'Use namespaces or rename class',
                'severity' => 2
            ],
            // Add more patterns as needed
        ];
        
        // Allow adding custom patterns via filter
        $this->conflict_patterns = apply_filters('wcr_conflict_patterns', $this->conflict_patterns);
    }
    
    public function get_patterns() {
        return $this->conflict_patterns;
    }
    
    public function add_pattern($type, $pattern, $solution, $severity = 2) {
        $this->conflict_patterns[$type] = [
            'pattern' => $pattern,
            'solution' => $solution,
            'severity' => $severity
        ];
    }
    
    public function match_pattern($code) {
        foreach ($this->conflict_patterns as $type => $data) {
            if (preg_match($data['pattern'], $code)) {
                return [
                    'type' => $type,
                    'solution' => $data['solution'],
                    'severity' => $data['severity']
                ];
            }
        }
        return false;
    }
}