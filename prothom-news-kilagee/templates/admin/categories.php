<?php
/**
 * Categories Admin Template
 */
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap">
    <h1><?php _e('Categories Management', 'hybrid-news-live'); ?></h1>
    
    <div style="display: flex; gap: 20px;">
        <!-- Add New Category Form -->
        <div style="flex: 1; max-width: 400px;">
            <div class="postbox">
                <h3 class="hndle"><?php _e('Add New Category', 'hybrid-news-live'); ?></h3>
                <div class="inside">
                    <form method="post">
                        <?php wp_nonce_field('add_category'); ?>
                        
                        <table class="form-table">
                            <tr>
                                <th><label for="name"><?php _e('Name', 'hybrid-news-live'); ?></label></th>
                                <td><input type="text" name="name" id="name" required style="width: 100%;" /></td>
                            </tr>
                            <tr>
                                <th><label for="slug"><?php _e('Slug', 'hybrid-news-live'); ?></label></th>
                                <td><input type="text" name="slug" id="slug" style="width: 100%;" /></td>
                            </tr>
                            <tr>
                                <th><label for="description"><?php _e('Description', 'hybrid-news-live'); ?></label></th>
                                <td><textarea name="description" id="description" rows="3" style="width: 100%;"></textarea></td>
                            </tr>
                            <tr>
                                <th><label for="parent_id"><?php _e('Parent Category', 'hybrid-news-live'); ?></label></th>
                                <td>
                                    <select name="parent_id" id="parent_id" style="width: 100%;">
                                        <option value="0"><?php _e('None', 'hybrid-news-live'); ?></option>
                                        <?php if (!empty($categories)): ?>
                                            <?php foreach ($categories as $category): ?>
                                                <option value="<?php echo esc_attr($category->id); ?>">
                                                    <?php echo esc_html($category->name); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="color"><?php _e('Color', 'hybrid-news-live'); ?></label></th>
                                <td><input type="color" name="color" id="color" value="#007cba" /></td>
                            </tr>
                            <tr>
                                <th><label for="sort_order"><?php _e('Sort Order', 'hybrid-news-live'); ?></label></th>
                                <td><input type="number" name="sort_order" id="sort_order" value="0" style="width: 100%;" /></td>
                            </tr>
                        </table>
                        
                        <p class="submit">
                            <input type="submit" name="add_category" class="button-primary" value="<?php _e('Add Category', 'hybrid-news-live'); ?>" />
                        </p>
                    </form>
                </div>
            </div>
        </div>

        <!-- Categories List -->
        <div style="flex: 2;">
            <div class="postbox">
                <h3 class="hndle"><?php _e('Existing Categories', 'hybrid-news-live'); ?></h3>
                <div class="inside">
                    <table class="wp-list-table widefat fixed striped">
                        <thead>
                            <tr>
                                <th><?php _e('Name', 'hybrid-news-live'); ?></th>
                                <th><?php _e('Slug', 'hybrid-news-live'); ?></th>
                                <th><?php _e('Posts Count', 'hybrid-news-live'); ?></th>
                                <th><?php _e('Color', 'hybrid-news-live'); ?></th>
                                <th><?php _e('Status', 'hybrid-news-live'); ?></th>
                                <th><?php _e('Actions', 'hybrid-news-live'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($categories)): ?>
                                <?php foreach ($categories as $category): ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo esc_html($category->name); ?></strong>
                                            <?php if ($category->description): ?>
                                                <br><small><?php echo esc_html($category->description); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo esc_html($category->slug); ?></td>
                                        <td><?php echo number_format($category->post_count ?? 0); ?></td>
                                        <td>
                                            <span style="display: inline-block; width: 20px; height: 20px; background-color: <?php echo esc_attr($category->color); ?>; border-radius: 3px;"></span>
                                            <?php echo esc_html($category->color); ?>
                                        </td>
                                        <td>
                                            <span class="status-<?php echo $category->is_active ? 'active' : 'inactive'; ?>">
                                                <?php echo $category->is_active ? __('Active', 'hybrid-news-live') : __('Inactive', 'hybrid-news-live'); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="#" class="button button-small edit-category" data-id="<?php echo esc_attr($category->id); ?>">
                                                <?php _e('Edit', 'hybrid-news-live'); ?>
                                            </a>
                                            <a href="#" class="button button-small toggle-status" 
                                               data-id="<?php echo esc_attr($category->id); ?>" 
                                               data-status="<?php echo $category->is_active ? '0' : '1'; ?>">
                                                <?php echo $category->is_active ? __('Deactivate', 'hybrid-news-live') : __('Activate', 'hybrid-news-live'); ?>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6"><?php _e('No categories found. Add your first category using the form on the left.', 'hybrid-news-live'); ?></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.status-active { color: #46b450; font-weight: bold; }
.status-inactive { color: #dc3232; }
</style>

<script>
jQuery(document).ready(function($) {
    // Auto-generate slug from name
    $('#name').on('input', function() {
        var name = $(this).val();
        var slug = name.toLowerCase()
            .replace(/[^a-z0-9\s]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .trim('-');
        $('#slug').val(slug);
    });
});
</script>
