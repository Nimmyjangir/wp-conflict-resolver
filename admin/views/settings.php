<div class="wrap">
    <h1><?php esc_html_e('Conflict Resolver Settings', 'wp-conflict-resolver'); ?></h1>
    
    <form method="post" action="options.php">
        <?php settings_fields('wcr_settings_group'); ?>
        <?php do_settings_sections('wcr_settings_group'); ?>
        
        <h2><?php esc_html_e('General Settings', 'wp-conflict-resolver'); ?></h2>
        <table class="form-table">
            <tr valign="top">
                <th scope="row"><?php esc_html_e('Scan Schedule', 'wp-conflict-resolver'); ?></th>
                <td>
                    <select name="wcr_scan_schedule">
                        <option value="daily" <?php selected(get_option('wcr_scan_schedule'), 'daily'); ?>>
                            <?php esc_html_e('Daily', 'wp-conflict-resolver'); ?>
                        </option>
                        <option value="weekly" <?php selected(get_option('wcr_scan_schedule'), 'weekly'); ?>>
                            <?php esc_html_e('Weekly', 'wp-conflict-resolver'); ?>
                        </option>
                        <option value="monthly" <?php selected(get_option('wcr_scan_schedule'), 'monthly'); ?>>
                            <?php esc_html_e('Monthly', 'wp-conflict-resolver'); ?>
                        </option>
                        <option value="manual" <?php selected(get_option('wcr_scan_schedule'), 'manual'); ?>>
                            <?php esc_html_e('Manual Only', 'wp-conflict-resolver'); ?>
                        </option>
                    </select>
                </td>
            </tr>
        </table>
        
        <h2><?php esc_html_e('Premium License', 'wp-conflict-resolver'); ?></h2>
        <table class="form-table">
            <tr valign="top">
                <th scope="row"><?php esc_html_e('License Key', 'wp-conflict-resolver'); ?></th>
                <td>
                    <?php if (get_option('wcr_license_valid')) : ?>
                        <input type="text" class="regular-text" value="<?php echo esc_attr(get_option('wcr_license_key')); ?>" disabled />
                        <button type="button" id="wcr-deactivate-license" class="button button-secondary">
                            <?php esc_html_e('Deactivate License', 'wp-conflict-resolver'); ?>
                        </button>
                        <p class="description" style="color:green;">
                            <?php esc_html_e('Premium features are active!', 'wp-conflict-resolver'); ?>
                        </p>
                    <?php else : ?>
                        <input type="text" id="wcr-license-key" class="regular-text" placeholder="<?php esc_attr_e('Enter your license key', 'wp-conflict-resolver'); ?>" />
                        <button type="button" id="wcr-validate-license" class="button button-primary">
                            <?php esc_html_e('Activate License', 'wp-conflict-resolver'); ?>
                        </button>
                        <p class="description">
                            <?php esc_html_e('Enter your license key to enable premium features', 'wp-conflict-resolver'); ?>
                        </p>
                        <p>
                            <a href="https://yourwebsite.com/purchase" target="_blank">
                                <?php esc_html_e('Get a license key', 'wp-conflict-resolver'); ?>
                            </a>
                        </p>
                    <?php endif; ?>
                    <div id="wcr-license-message"></div>
                </td>
            </tr>
        </table>
        
        <?php submit_button(); ?>
    </form>
</div>