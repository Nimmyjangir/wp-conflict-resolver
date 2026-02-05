<div class="wrap wcr-dashboard">
    <h1><?php esc_html_e('WordPress Conflict Resolver', 'wp-conflict-resolver'); ?></h1>
    
    <div class="wcr-stats-container">
        <div class="wcr-stat-card">
            <h3><?php esc_html_e('Active Plugins', 'wp-conflict-resolver'); ?></h3>
            <span class="wcr-stat-value" id="wcr-active-plugins">0</span>
        </div>
        <div class="wcr-stat-card">
            <h3><?php esc_html_e('Detected Conflicts', 'wp-conflict-resolver'); ?></h3>
            <span class="wcr-stat-value" id="wcr-conflict-count">0</span>
        </div>
        <div class="wcr-stat-card">
            <h3><?php esc_html_e('Last Scan', 'wp-conflict-resolver'); ?></h3>
            <span class="wcr-stat-value" id="wcr-last-scan"><?php echo esc_html(get_option('wcr_last_scan') ? date_i18n('Y-m-d H:i', get_option('wcr_last_scan')) : __('Never', 'wp-conflict-resolver')); ?></span>
        </div>
    </div>
    
    <div class="wcr-scan-container">
        <button id="wcr-run-scan" class="button button-primary">
            <?php esc_html_e('Run Conflict Scan', 'wp-conflict-resolver'); ?>
        </button>
        <span class="spinner" id="wcr-scan-spinner"></span>
    </div>
    
    <div id="wcr-scan-results" class="wcr-results-container" style="display:none;">
        <h2><?php esc_html_e('Scan Results', 'wp-conflict-resolver'); ?></h2>
        <div class="wcr-results-grid">
            <div class="wcr-conflicts-list">
                <h3><?php esc_html_e('Detected Conflicts', 'wp-conflict-resolver'); ?></h3>
                <div id="wcr-conflicts-table"></div>
            </div>
            <div class="wcr-conflict-details">
                <h3><?php esc_html_e('Conflict Details', 'wp-conflict-resolver'); ?></h3>
                <div id="wcr-details-container"></div>
            </div>
        </div>
    </div>
    
    <?php if (!get_option('wcr_license_valid')) : ?>
    <div class="wcr-upgrade-notice">
        <h3><?php esc_html_e('Upgrade to Premium', 'wp-conflict-resolver'); ?></h3>
        <p><?php esc_html_e('Get automated conflict resolution and advanced features with our premium version!', 'wp-conflict-resolver'); ?></p>
        <a href="#" class="button button-secondary"><?php esc_html_e('Learn More', 'wp-conflict-resolver'); ?></a>
    </div>
    <?php endif; ?>
</div>