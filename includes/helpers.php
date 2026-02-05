<?php
if (!defined('ABSPATH')) exit;

/**
 * Utility functions for WP Conflict Resolver
 */

/**
 * Get all active plugins with their versions
 */
function wcr_get_active_plugins_info() {
    $active_plugins = get_option('active_plugins');
    $plugins_info = [];
    
    foreach ($active_plugins as $plugin) {
        $plugin_data = get_plugin_data(WP_PLUGIN_DIR . '/' . $plugin);
        $plugins_info[$plugin] = [
            'name' => $plugin_data['Name'],
            'version' => $plugin_data['Version'],
            'path' => $plugin
        ];
    }
    
    return $plugins_info;
}

/**
 * Get current theme info
 */
function wcr_get_theme_info() {
    $theme = wp_get_theme();
    return [
        'name' => $theme->get('Name'),
        'version' => $theme->get('Version'),
        'parent' => $theme->parent() ? $theme->parent()->get('Name') : false
    ];
}

/**
 * Log a message to debug log
 */
function wcr_log($message) {
    if (defined('WP_DEBUG') && WP_DEBUG) {
        error_log('[WCR] ' . $message);
    }
}

/**
 * Get severity label
 */
function wcr_get_severity_label($severity) {
    $labels = [
        1 => __('Low', 'wp-conflict-resolver'),
        2 => __('Medium', 'wp-conflict-resolver'),
        3 => __('High', 'wp-conflict-resolver')
    ];
    
    return $labels[$severity] ?? __('Unknown', 'wp-conflict-resolver');
}

/**
 * Check if premium features are available
 */
function wcr_is_premium() {
    return get_option('wcr_license_valid', false);
}

/**
 * Sanitize code input
 */
function wcr_sanitize_code($code) {
    // Basic sanitization for code display
    return htmlspecialchars($code, ENT_QUOTES, 'UTF-8');
}