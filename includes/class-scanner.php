<?php
class WCR_Scanner {
    private $conflicts = [];
    private $active_plugins = [];
    private $theme_files = [];
    
    public function __construct() {
        $this->load_active_plugins();
        $this->load_theme();
    }
    
    private function load_active_plugins() {
        $this->active_plugins = get_option('active_plugins');
    }
    
    private function load_theme() {
        $theme = wp_get_theme();
        $this->theme_files = [
            'stylesheet' => $theme->get_stylesheet_directory(),
            'template' => $theme->get_template_directory()
        ];
    }

    public function scan_single_plugin($plugin_path) {
    $plugin_dir = WP_PLUGIN_DIR . '/' . dirname($plugin_path);
    $files = $this->get_php_files($plugin_dir);
     if (isset($this->scanned_plugins[$plugin_path])) {
        return $this->scanned_plugins[$plugin_path];
    }
    foreach ($files as $file) {
        $content = file_get_contents($file);
        $this->check_for_conflicts($content, $plugin_path, $file);
    }
    
    $this->scanned_plugins[$plugin_path] = $this->conflicts;
    return $this->conflicts;
}

public function scan_single_theme($theme_slug) {
    $theme = wp_get_theme($theme_slug);
    $theme_dir = $theme->get_stylesheet_directory();
    $files = $this->get_php_files($theme_dir);
    
    foreach ($files as $file) {
        $content = file_get_contents($file);
        $this->check_for_conflicts($content, 'theme:'.$theme_slug, $file);
    }
    
    return $this->conflicts;
}
    
    public function full_scan() {
        $this->detect_plugin_conflicts();
        $this->detect_theme_conflicts();
        $this->detect_hook_conflicts();
        $this->detect_asset_conflicts();
        
        return $this->conflicts;
    }
    
    private function detect_plugin_conflicts() {
        // Basic implementation - compare plugin files
        $plugin_files = [];
        
        foreach ($this->active_plugins as $plugin) {
            $plugin_dir = WP_PLUGIN_DIR . '/' . dirname($plugin);
            $files = $this->get_php_files($plugin_dir);
            
            foreach ($files as $file) {
                $content = file_get_contents($file);
                $this->check_for_conflicts($content, $plugin, $file);
            }
        }
    }
    
    private function detect_theme_conflicts() {
        // Check theme files for potential conflicts
        if (!empty($this->theme_files['stylesheet'])) {
            $files = $this->get_php_files($this->theme_files['stylesheet']);
            
            foreach ($files as $file) {
                $content = file_get_contents($file);
                $this->check_for_conflicts($content, 'theme', $file);
            }
        }
    }
    
    private function detect_hook_conflicts() {
        global $wp_filter;
        
        // Check for duplicate hook callbacks
        foreach ($wp_filter as $hook => $callbacks) {
            $callback_counts = [];
            
            foreach ($callbacks as $priority => $actions) {
                foreach ($actions as $action) {
                    if (is_array($action['function'])) {
                        $key = is_object($action['function'][0]) 
                            ? get_class($action['function'][0]) . '::' . $action['function'][1]
                            : $action['function'][0] . '::' . $action['function'][1];
                    } else {
                        $key = $action['function'];
                    }
                    
                    if (!isset($callback_counts[$key])) {
                        $callback_counts[$key] = 0;
                    }
                    $callback_counts[$key]++;
                }
            }
            
            foreach ($callback_counts as $callback => $count) {
                if ($count > 1) {
                    $this->conflicts[] = [
                        'type' => 'hook_conflict',
                        'source' => $callback,
                        'target' => $hook,
                        'details' => "Multiple ($count) callbacks registered for the same hook",
                        'severity' => 2
                    ];
                }
            }
        }
    }
    
    private function detect_asset_conflicts() {
        global $wp_scripts, $wp_styles;
        
        // Check script handles
        $script_handles = [];
        foreach ($wp_scripts->registered as $handle => $script) {
            if (isset($script_handles[$script->src])) {
                $this->conflicts[] = [
                    'type' => 'script_conflict',
                    'source' => $handle,
                    'target' => $script_handles[$script->src],
                    'details' => "Duplicate script registration for {$script->src}",
                    'severity' => 2
                ];
            } else {
                $script_handles[$script->src] = $handle;
            }
        }
        
        // Check style handles
        $style_handles = [];
        foreach ($wp_styles->registered as $handle => $style) {
            if (isset($style_handles[$style->src])) {
                $this->conflicts[] = [
                    'type' => 'style_conflict',
                    'source' => $handle,
                    'target' => $style_handles[$style->src],
                    'details' => "Duplicate style registration for {$style->src}",
                    'severity' => 2
                ];
            } else {
                $style_handles[$style->src] = $handle;
            }
        }
    }
    
    private function get_php_files($dir) {
        $files = [];
        
        if (is_dir($dir)) {
            $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
            
            foreach ($iterator as $file) {
                if ($file->isFile() && $file->getExtension() === 'php') {
                    $files[] = $file->getPathname();
                }
            }
        }
        
        return $files;
    }
    
    private function check_for_conflicts($content, $source, $file) {
        // Check for function conflicts
        if (preg_match_all('/function\s+([a-zA-Z0-9_]+)\s*\(/', $content, $matches)) {
            foreach ($matches[1] as $function) {
                if (function_exists($function)) {
                    $this->conflicts[] = [
                        'type' => 'function_conflict',
                        'source' => $source,
                        'target' => $function,
                        'file' => $file,
                        'details' => "Function $function() already exists",
                        'severity' => 3
                    ];
                }
            }
        }
        
        // Check for class conflicts
        if (preg_match_all('/class\s+([a-zA-Z0-9_]+)/', $content, $matches)) {
            foreach ($matches[1] as $class) {
                if (class_exists($class)) {
                    $this->conflicts[] = [
                        'type' => 'class_conflict',
                        'source' => $source,
                        'target' => $class,
                        'file' => $file,
                        'details' => "Class $class already exists",
                        'severity' => 3
                    ];
                }
            }
        }
    }
    
    private function log_conflict($data) {
        global $wpdb;
        $wpdb->insert($wpdb->prefix . 'wcr_conflicts', $data);
    }
}