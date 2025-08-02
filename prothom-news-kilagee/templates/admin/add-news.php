<?php
/**
 * Add News Admin Template
 */
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap">
    <h1><?php echo $news_post ? __('Edit News Post', 'hybrid-news-live') : __('Add New News', 'hybrid-news-live'); ?></h1>
    
    <form method="post" enctype="multipart/form-data">
        <?php wp_nonce_field('save_news'); ?>
        
        <div class="postbox-container" style="width: 75%; float: left;">
            <div class="postbox">
                <h3 class="hndle"><?php _e('News Content', 'hybrid-news-live'); ?></h3>
                <div class="inside">
                    <table class="form-table">
                        <tr>
                            <th scope="row">
                                <label for="title"><?php _e('Title', 'hybrid-news-live'); ?> *</label>
                            </th>
                            <td>
                                <input type="text" id="title" name="title" value="<?php echo esc_attr($news_post->title ?? ''); ?>" 
                                       class="regular-text" required style="width: 100%;" />
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <label for="content"><?php _e('Content', 'hybrid-news-live'); ?> *</label>
                            </th>
                            <td>
                                <?php
                                wp_editor(
                                    $news_post->content ?? '',
                                    'content',
                                    array(
                                        'textarea_name' => 'content',
                                        'media_buttons' => true,
                                        'textarea_rows' => 15,
                                        'teeny' => false
                                    )
                                );
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <label for="excerpt"><?php _e('Excerpt', 'hybrid-news-live'); ?></label>
                            </th>
                            <td>
                                <textarea id="excerpt" name="excerpt" rows="3" style="width: 100%;"><?php echo esc_textarea($news_post->excerpt ?? ''); ?></textarea>
                                <p class="description"><?php _e('Leave empty to auto-generate from content.', 'hybrid-news-live'); ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <label for="location"><?php _e('Location/Dateline', 'hybrid-news-live'); ?></label>
                            </th>
                            <td>
                                <input type="text" id="location" name="location" value="<?php echo esc_attr($news_post->location ?? ''); ?>" 
                                       class="regular-text" placeholder="<?php _e('e.g., New York, NY', 'hybrid-news-live'); ?>" />
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <label for="source_url"><?php _e('Source URL', 'hybrid-news-live'); ?></label>
                            </th>
                            <td>
                                <input type="url" id="source_url" name="source_url" value="<?php echo esc_attr($news_post->source_url ?? ''); ?>" 
                                       class="regular-text" placeholder="https://" />
                                <p class="description"><?php _e('Original source if republishing.', 'hybrid-news-live'); ?></p>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="postbox-container" style="width: 23%; float: right;">
            <!-- Publication Settings -->
            <div class="postbox">
                <h3 class="hndle"><?php _e('Publication', 'hybrid-news-live'); ?></h3>
                <div class="inside">
                    <p>
                        <label for="status"><?php _e('Status', 'hybrid-news-live'); ?></label><br>
                        <select id="status" name="status" style="width: 100%;">
                            <option value="draft" <?php selected($news_post->status ?? 'draft', 'draft'); ?>>
                                <?php _e('Draft', 'hybrid-news-live'); ?>
                            </option>
                            <option value="published" <?php selected($news_post->status ?? '', 'published'); ?>>
                                <?php _e('Published', 'hybrid-news-live'); ?>
                            </option>
                            <option value="breaking" <?php selected($news_post->status ?? '', 'breaking'); ?>>
                                <?php _e('Breaking News', 'hybrid-news-live'); ?>
                            </option>
                        </select>
                    </p>
                    
                    <p>
                        <label>
                            <input type="checkbox" name="is_featured" value="1" 
                                   <?php checked($news_post->is_featured ?? 0, 1); ?> />
                            <?php _e('Featured Article', 'hybrid-news-live'); ?>
                        </label>
                    </p>
                    
                    <p>
                        <label for="publish_time"><?php _e('Publish Date', 'hybrid-news-live'); ?></label><br>
                        <input type="datetime-local" id="publish_time" name="publish_time" 
                               value="<?php echo ($news_post && isset($news_post->publish_time)) ? date('Y-m-d\TH:i', strtotime($news_post->publish_time)) : ''; ?>" 
                               style="width: 100%;" />
                    </p>
                </div>
            </div>

            <!-- Category -->
            <div class="postbox">
                <h3 class="hndle"><?php _e('Category', 'hybrid-news-live'); ?></h3>
                <div class="inside">
                    <select name="category_id" style="width: 100%;" required>
                        <option value=""><?php _e('Select Category', 'hybrid-news-live'); ?></option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo esc_attr($category->id); ?>" 
                                    <?php selected($news_post->category_id ?? '', $category->id); ?>>
                                <?php echo esc_html($category->name); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Language -->
            <div class="postbox">
                <h3 class="hndle"><?php _e('Language', 'hybrid-news-live'); ?></h3>
                <div class="inside">
                    <select name="lang" style="width: 100%;">
                        <option value="en" <?php selected($news_post->lang ?? 'en', 'en'); ?>>English</option>
                        <option value="bn" <?php selected($news_post->lang ?? '', 'bn'); ?>>বাংলা</option>
                        <option value="ar" <?php selected($news_post->lang ?? '', 'ar'); ?>>العربية</option>
                        <option value="hi" <?php selected($news_post->lang ?? '', 'hi'); ?>>हिन्दी</option>
                    </select>
                </div>
            </div>

            <!-- Featured Image -->
            <div class="postbox">
                <h3 class="hndle"><?php _e('Featured Image', 'hybrid-news-live'); ?></h3>
                <div class="inside">
                    <input type="file" name="featured_image" accept="image/*" style="width: 100%;" />
                    <?php if (!empty($news_post->featured_image)): ?>
                        <p><?php _e('Current image:', 'hybrid-news-live'); ?> 
                           <a href="<?php echo esc_url($news_post->featured_image); ?>" target="_blank">
                               <?php _e('View', 'hybrid-news-live'); ?>
                           </a>
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Tags -->
            <div class="postbox">
                <h3 class="hndle"><?php _e('Tags', 'hybrid-news-live'); ?></h3>
                <div class="inside">
                    <input type="text" name="tags" value="<?php echo esc_attr($news_post->tags ?? ''); ?>" 
                           style="width: 100%;" placeholder="<?php _e('Comma-separated tags', 'hybrid-news-live'); ?>" />
                </div>
            </div>
        </div>

        <div style="clear: both;"></div>
        
        <p class="submit">
            <input type="submit" name="save_news" class="button-primary" 
                   value="<?php echo $news_post ? __('Update News', 'hybrid-news-live') : __('Publish News', 'hybrid-news-live'); ?>" />
            <a href="<?php echo admin_url('admin.php?page=hybrid-news-manage'); ?>" class="button">
                <?php _e('Back to List', 'hybrid-news-live'); ?>
            </a>
        </p>
    </form>
</div>
