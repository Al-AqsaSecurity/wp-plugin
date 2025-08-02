<?php
/**
 * Manage News Admin Template
 */
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap">
    <h1><?php _e('Manage News Posts', 'hybrid-news-live'); ?></h1>
    
    <div class="tablenav top">
        <div class="alignleft actions bulkactions">
            <select name="action" id="bulk-action-selector-top">
                <option value="-1"><?php _e('Bulk Actions', 'hybrid-news-live'); ?></option>
                <option value="publish"><?php _e('Publish', 'hybrid-news-live'); ?></option>
                <option value="unpublish"><?php _e('Unpublish', 'hybrid-news-live'); ?></option>
                <option value="delete"><?php _e('Delete', 'hybrid-news-live'); ?></option>
            </select>
            <input type="submit" id="doaction" class="button action" value="<?php _e('Apply', 'hybrid-news-live'); ?>">
        </div>
        
        <div class="alignright actions">
            <a href="<?php echo admin_url('admin.php?page=hybrid-news-add'); ?>" class="button button-primary">
                <?php _e('Add New News', 'hybrid-news-live'); ?>
            </a>
        </div>
    </div>

    <table class="wp-list-table widefat fixed striped posts">
        <thead>
            <tr>
                <td class="manage-column column-cb check-column">
                    <input type="checkbox" />
                </td>
                <th class="manage-column column-title"><?php _e('Title', 'hybrid-news-live'); ?></th>
                <th class="manage-column column-category"><?php _e('Category', 'hybrid-news-live'); ?></th>
                <th class="manage-column column-status"><?php _e('Status', 'hybrid-news-live'); ?></th>
                <th class="manage-column column-views"><?php _e('Views', 'hybrid-news-live'); ?></th>
                <th class="manage-column column-date"><?php _e('Date', 'hybrid-news-live'); ?></th>
                <th class="manage-column column-actions"><?php _e('Actions', 'hybrid-news-live'); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($news_posts)): ?>
                <?php foreach ($news_posts as $post): ?>
                    <tr>
                        <th class="check-column">
                            <input type="checkbox" name="post[]" value="<?php echo esc_attr($post->id); ?>" />
                        </th>
                        <td class="column-title">
                            <strong>
                                <a href="<?php echo admin_url('admin.php?page=hybrid-news-add&edit=' . $post->id); ?>">
                                    <?php echo esc_html($post->title); ?>
                                </a>
                            </strong>
                            <?php if ($post->is_breaking): ?>
                                <span class="post-state"><?php _e('Breaking', 'hybrid-news-live'); ?></span>
                            <?php endif; ?>
                            <?php if ($post->is_featured): ?>
                                <span class="post-state"><?php _e('Featured', 'hybrid-news-live'); ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="column-category">
                            <?php echo esc_html($post->category_name ?: __('Uncategorized', 'hybrid-news-live')); ?>
                        </td>
                        <td class="column-status">
                            <span class="status-<?php echo esc_attr($post->status); ?>">
                                <?php echo esc_html(ucfirst($post->status)); ?>
                            </span>
                        </td>
                        <td class="column-views">
                            <?php echo number_format($post->view_count); ?>
                        </td>
                        <td class="column-date">
                            <?php echo esc_html(date('Y/m/d g:i A', strtotime($post->publish_time ?: $post->created_at))); ?>
                        </td>
                        <td class="column-actions">
                            <a href="<?php echo admin_url('admin.php?page=hybrid-news-add&edit=' . $post->id); ?>" class="button button-small">
                                <?php _e('Edit', 'hybrid-news-live'); ?>
                            </a>
                            <a href="#" class="button button-small delete-post" data-id="<?php echo esc_attr($post->id); ?>">
                                <?php _e('Delete', 'hybrid-news-live'); ?>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="no-items">
                        <?php _e('No news posts found.', 'hybrid-news-live'); ?>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php if ($total_pages > 1): ?>
        <div class="tablenav bottom">
            <div class="tablenav-pages">
                <?php
                echo paginate_links(array(
                    'base' => add_query_arg('paged', '%#%'),
                    'format' => '',
                    'prev_text' => __('&laquo;'),
                    'next_text' => __('&raquo;'),
                    'total' => $total_pages,
                    'current' => $page
                ));
                ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
jQuery(document).ready(function($) {
    $('.delete-post').click(function(e) {
        e.preventDefault();
        if (confirm('<?php _e('Are you sure you want to delete this post?', 'hybrid-news-live'); ?>')) {
            var postId = $(this).data('id');
            $.post(ajaxurl, {
                action: 'hybrid_news_delete_post',
                post_id: postId,
                nonce: '<?php echo wp_create_nonce('delete_post'); ?>'
            }, function(response) {
                if (response.success) {
                    location.reload();
                } else {
                    alert('Error deleting post');
                }
            });
        }
    });
});
</script>
