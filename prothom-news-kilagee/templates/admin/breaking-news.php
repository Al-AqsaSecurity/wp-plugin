<?php
/**
 * Breaking News Admin Template
 */
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap">
    <h1><?php _e('Breaking News Management', 'hybrid-news-live'); ?></h1>
    
    <div class="tablenav top">
        <div class="alignright actions">
            <a href="<?php echo admin_url('admin.php?page=hybrid-news-add&status=breaking'); ?>" class="button button-primary">
                <?php _e('Add Breaking News', 'hybrid-news-live'); ?>
            </a>
        </div>
    </div>

    <!-- Breaking News Posts -->
    <div class="postbox">
        <h3 class="hndle"><?php _e('Current Breaking News', 'hybrid-news-live'); ?></h3>
        <div class="inside">
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th><?php _e('Title', 'hybrid-news-live'); ?></th>
                        <th><?php _e('Published', 'hybrid-news-live'); ?></th>
                        <th><?php _e('Views', 'hybrid-news-live'); ?></th>
                        <th><?php _e('Actions', 'hybrid-news-live'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($breaking_news)): ?>
                        <?php foreach ($breaking_news as $news): ?>
                            <tr>
                                <td>
                                    <strong><?php echo esc_html($news->title); ?></strong>
                                    <div class="breaking-badge" style="color: #dc3232; font-weight: bold; font-size: 11px;">
                                        <?php _e('BREAKING', 'hybrid-news-live'); ?>
                                    </div>
                                </td>
                                <td><?php echo esc_html(date('Y/m/d g:i A', strtotime($news->publish_time))); ?></td>
                                <td><?php echo number_format($news->view_count); ?></td>
                                <td>
                                    <a href="<?php echo admin_url('admin.php?page=hybrid-news-add&edit=' . $news->id); ?>" class="button button-small">
                                        <?php _e('Edit', 'hybrid-news-live'); ?>
                                    </a>
                                    <a href="#" class="button button-small remove-breaking" data-id="<?php echo esc_attr($news->id); ?>">
                                        <?php _e('Remove Breaking', 'hybrid-news-live'); ?>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4"><?php _e('No breaking news posts found.', 'hybrid-news-live'); ?></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Live Highlights -->
    <div class="postbox" style="margin-top: 20px;">
        <h3 class="hndle"><?php _e('Live Highlights', 'hybrid-news-live'); ?></h3>
        <div class="inside">
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th><?php _e('Highlight Text', 'hybrid-news-live'); ?></th>
                        <th><?php _e('Post', 'hybrid-news-live'); ?></th>
                        <th><?php _e('Priority', 'hybrid-news-live'); ?></th>
                        <th><?php _e('Created', 'hybrid-news-live'); ?></th>
                        <th><?php _e('Actions', 'hybrid-news-live'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($highlights)): ?>
                        <?php foreach ($highlights as $highlight): ?>
                            <tr>
                                <td><?php echo esc_html(wp_trim_words($highlight->short_text ?? $highlight->text ?? '', 10)); ?></td>
                                <td><?php echo esc_html($highlight->post_title ?: __('N/A', 'hybrid-news-live')); ?></td>
                                <td>
                                    <span class="priority-<?php echo esc_attr($highlight->priority ?? 'medium'); ?>">
                                        <?php echo esc_html(ucfirst($highlight->priority ?? 'medium')); ?>
                                    </span>
                                </td>
                                <td><?php echo esc_html(date('Y/m/d g:i A', strtotime($highlight->created_at))); ?></td>
                                <td>
                                    <a href="#" class="button button-small edit-highlight" data-id="<?php echo esc_attr($highlight->id); ?>">
                                        <?php _e('Edit', 'hybrid-news-live'); ?>
                                    </a>
                                    <a href="#" class="button button-small delete-highlight" data-id="<?php echo esc_attr($highlight->id); ?>">
                                        <?php _e('Delete', 'hybrid-news-live'); ?>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5"><?php _e('No highlights found.', 'hybrid-news-live'); ?></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.priority-high { color: #dc3232; font-weight: bold; }
.priority-medium { color: #ff6900; font-weight: bold; }
.priority-low { color: #007cba; }
</style>
