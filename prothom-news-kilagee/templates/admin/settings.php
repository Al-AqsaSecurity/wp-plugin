<?php
/**
 * Settings Admin Template
 */
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap">
    <h1><?php _e('Plugin Settings', 'hybrid-news-live'); ?></h1>
    
    <form method="post" action="options.php">
        <?php
        settings_fields('hybrid_news_settings');
        do_settings_sections('hybrid_news_settings');
        ?>
        
        <div class="postbox-container">
            <!-- General Settings -->
            <div class="postbox">
                <h3 class="hndle"><?php _e('General Settings', 'hybrid-news-live'); ?></h3>
                <div class="inside">
                    <table class="form-table">
                        <tr>
                            <th scope="row">
                                <label for="default_language"><?php _e('Default Language', 'hybrid-news-live'); ?></label>
                            </th>
                            <td>
                                <select id="default_language" name="hybrid_news_default_language">
                                    <option value="en" <?php selected(get_option('hybrid_news_default_language', 'en'), 'en'); ?>>English</option>
                                    <option value="bn" <?php selected(get_option('hybrid_news_default_language'), 'bn'); ?>>বাংলা</option>
                                    <option value="ar" <?php selected(get_option('hybrid_news_default_language'), 'ar'); ?>>العربية</option>
                                    <option value="hi" <?php selected(get_option('hybrid_news_default_language'), 'hi'); ?>>हिन्दी</option>
                                </select>
                                <p class="description"><?php _e('Default language for new posts.', 'hybrid-news-live'); ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <label for="posts_per_page"><?php _e('Posts Per Page', 'hybrid-news-live'); ?></label>
                            </th>
                            <td>
                                <input type="number" id="posts_per_page" name="hybrid_news_posts_per_page" 
                                       value="<?php echo esc_attr(get_option('hybrid_news_posts_per_page', 10)); ?>" 
                                       min="1" max="100" />
                                <p class="description"><?php _e('Number of posts to display per page in admin.', 'hybrid-news-live'); ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <label for="contact_email"><?php _e('Contact Email', 'hybrid-news-live'); ?></label>
                            </th>
                            <td>
                                <input type="email" id="contact_email" name="hybrid_news_contact_email" 
                                       value="<?php echo esc_attr(get_option('hybrid_news_contact_email', get_option('admin_email'))); ?>" 
                                       class="regular-text" />
                                <p class="description"><?php _e('Email for user submissions and notifications.', 'hybrid-news-live'); ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <?php _e('Enable Comments', 'hybrid-news-live'); ?>
                            </th>
                            <td>
                                <label>
                                    <input type="checkbox" name="hybrid_news_enable_comments" value="1" 
                                           <?php checked(get_option('hybrid_news_enable_comments', 1), 1); ?> />
                                    <?php _e('Allow comments on news posts', 'hybrid-news-live'); ?>
                                </label>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <?php _e('Enable Multilingual', 'hybrid-news-live'); ?>
                            </th>
                            <td>
                                <label>
                                    <input type="checkbox" name="hybrid_news_enable_multilingual" value="1" 
                                           <?php checked(get_option('hybrid_news_enable_multilingual', 1), 1); ?> />
                                    <?php _e('Enable multilingual support', 'hybrid-news-live'); ?>
                                </label>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Breaking News Settings -->
            <div class="postbox">
                <h3 class="hndle"><?php _e('Breaking News Settings', 'hybrid-news-live'); ?></h3>
                <div class="inside">
                    <table class="form-table">
                        <tr>
                            <th scope="row">
                                <label for="breaking_ticker_speed"><?php _e('Ticker Speed', 'hybrid-news-live'); ?></label>
                            </th>
                            <td>
                                <input type="number" id="breaking_ticker_speed" name="hybrid_news_breaking_ticker_speed" 
                                       value="<?php echo esc_attr(get_option('hybrid_news_breaking_ticker_speed', 50)); ?>" 
                                       min="10" max="200" />
                                <p class="description"><?php _e('Speed in pixels per second for breaking news ticker.', 'hybrid-news-live'); ?></p>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Live Updates Settings -->
            <div class="postbox">
                <h3 class="hndle"><?php _e('Live Updates Settings', 'hybrid-news-live'); ?></h3>
                <div class="inside">
                    <table class="form-table">
                        <tr>
                            <th scope="row">
                                <?php _e('Enable Live Updates', 'hybrid-news-live'); ?>
                            </th>
                            <td>
                                <label>
                                    <input type="checkbox" name="hybrid_news_enable_live_updates" value="1" 
                                           <?php checked(get_option('hybrid_news_enable_live_updates', 1), 1); ?> />
                                    <?php _e('Enable real-time live updates', 'hybrid-news-live'); ?>
                                </label>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <label for="live_update_interval"><?php _e('Update Interval', 'hybrid-news-live'); ?></label>
                            </th>
                            <td>
                                <select id="live_update_interval" name="hybrid_news_live_update_interval">
                                    <option value="15" <?php selected(get_option('hybrid_news_live_update_interval', 30), 15); ?>>15 seconds</option>
                                    <option value="30" <?php selected(get_option('hybrid_news_live_update_interval', 30), 30); ?>>30 seconds</option>
                                    <option value="60" <?php selected(get_option('hybrid_news_live_update_interval', 30), 60); ?>>1 minute</option>
                                    <option value="300" <?php selected(get_option('hybrid_news_live_update_interval', 30), 300); ?>>5 minutes</option>
                                </select>
                                <p class="description"><?php _e('How often to check for live updates.', 'hybrid-news-live'); ?></p>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Database Settings -->
            <div class="postbox">
                <h3 class="hndle"><?php _e('Database Information', 'hybrid-news-live'); ?></h3>
                <div class="inside">
                    <p><?php _e('Database tables created by this plugin:', 'hybrid-news-live'); ?></p>
                    <ul style="list-style: disc; margin-left: 20px;">
                        <li><?php echo $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX; ?>posts</li>
                        <li><?php echo $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX; ?>categories</li>
                        <li><?php echo $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX; ?>media</li>
                        <li><?php echo $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX; ?>comments</li>
                        <li><?php echo $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX; ?>live_streams</li>
                        <li><?php echo $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX; ?>highlights</li>
                        <li><?php echo $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX; ?>newsletter</li>
                        <li><?php echo $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX; ?>user_submissions</li>
                        <li><?php echo $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX; ?>import_sources</li>
                        <li><?php echo $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX; ?>trending</li>
                        <li><?php echo $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX; ?>jobs</li>
                        <li><?php echo $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX; ?>campaigns</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <?php submit_button(__('Save Settings', 'hybrid-news-live')); ?>
    </form>
</div>
