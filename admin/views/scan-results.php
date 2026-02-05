<div class="wcr-scan-results">
    <table class="wp-list-table widefat fixed striped">
        <thead>
            <tr>
                <th><?php esc_html_e('Type', 'wp-conflict-resolver'); ?></th>
                <th><?php esc_html_e('Source', 'wp-conflict-resolver'); ?></th>
                <th><?php esc_html_e('Target', 'wp-conflict-resolver'); ?></th>
                <th><?php esc_html_e('Severity', 'wp-conflict-resolver'); ?></th>
                <th><?php esc_html_e('Actions', 'wp-conflict-resolver'); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($conflicts as $conflict) : ?>
            <tr data-conflict-id="<?php echo esc_attr($conflict->id); ?>">
                <td><?php echo esc_html($conflict->conflict_type); ?></td>
                <td><?php echo esc_html($conflict->source_plugin); ?></td>
                <td><?php echo esc_html($conflict->target_plugin); ?></td>
                <td>
                    <span class="wcr-severity-<?php echo esc_attr($conflict->severity); ?>">
                        <?php echo $this->get_severity_label($conflict->severity); ?>
                    </span>
                </td>
                <td>
                    <button class="button wcr-view-details" data-conflict-id="<?php echo esc_attr($conflict->id); ?>">
                        <?php esc_html_e('Details', 'wp-conflict-resolver'); ?>
                    </button>
                    <?php if (get_option('wcr_license_valid')) : ?>
                    <button class="button button-primary wcr-fix-now" data-conflict-id="<?php echo esc_attr($conflict->id); ?>">
                        <?php esc_html_e('Fix Now', 'wp-conflict-resolver'); ?>
                    </button>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>