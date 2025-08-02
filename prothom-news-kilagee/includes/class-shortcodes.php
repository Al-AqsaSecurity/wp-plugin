<?php
/**
 * Shortcodes for frontend display
 *
 * @package HybridNewsLive
 */

class Hybrid_News_Live_Shortcodes {

    public function __construct() {
        $this->register_shortcodes();
    }

    /**
     * Register all shortcodes
     */
    private function register_shortcodes() {
        add_shortcode('hybrid_breaking_ticker', array($this, 'breaking_ticker'));
        add_shortcode('hybrid_latest_news', array($this, 'latest_news'));
        add_shortcode('hybrid_news_grid', array($this, 'news_grid'));
        add_shortcode('hybrid_news_slider', array($this, 'news_slider'));
        add_shortcode('hybrid_category_news', array($this, 'category_news'));
        add_shortcode('hybrid_trending_news', array($this, 'trending_news'));
        add_shortcode('hybrid_featured_news', array($this, 'featured_news'));
        add_shortcode('hybrid_live_stream', array($this, 'live_stream'));
        add_shortcode('hybrid_live_updates', array($this, 'live_updates'));
        add_shortcode('hybrid_weather_widget', array($this, 'weather_widget'));
        add_shortcode('hybrid_newsletter_signup', array($this, 'newsletter_signup'));
        add_shortcode('hybrid_news_search', array($this, 'news_search'));
        add_shortcode('hybrid_social_feeds', array($this, 'social_feeds'));
        add_shortcode('hybrid_news_archive', array($this, 'news_archive'));
        add_shortcode('hybrid_user_submission', array($this, 'user_submission_form'));
        add_shortcode('hybrid_poll', array($this, 'poll_widget'));
        add_shortcode('hybrid_news_stats', array($this, 'news_stats'));
    }

    /**
     * Breaking news ticker shortcode
     */
    public function breaking_ticker($atts) {
        $atts = shortcode_atts(array(
            'count' => 10,
            'speed' => 50,
            'direction' => 'left',
            'background' => '#d32f2f',
            'text_color' => '#ffffff'
        ), $atts);

        ob_start();
        ?>
        <div class="hybrid-breaking-ticker" 
             data-speed="<?php echo esc_attr($atts['speed']); ?>"
             data-direction="<?php echo esc_attr($atts['direction']); ?>"
             style="background-color: <?php echo esc_attr($atts['background']); ?>; color: <?php echo esc_attr($atts['text_color']); ?>;">
            <div class="ticker-label">
                <span class="breaking-label"><?php _e('BREAKING', 'hybrid-news-live'); ?></span>
            </div>
            <div class="ticker-content">
                <div class="ticker-items" id="breaking-ticker-items">
                    <!-- Items loaded via AJAX -->
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Latest news shortcode
     */
    public function latest_news($atts) {
        $atts = shortcode_atts(array(
            'count' => 5,
            'category' => '',
            'layout' => 'list',
            'show_image' => 'yes',
            'show_excerpt' => 'yes',
            'show_date' => 'yes',
            'show_category' => 'yes'
        ), $atts);

        $posts_handler = new Hybrid_News_Live_Posts();
        
        $args = array(
            'limit' => (int)$atts['count'],
            'status' => 'published'
        );
        
        if ($atts['category']) {
            $category = $posts_handler->get_category_by_slug($atts['category']);
            if ($category && isset($category->id)) {
                $args['category_id'] = $category->id;
            }
        }
        
        $posts = $posts_handler->get_posts($args);
        
        if (empty($posts)) {
            return '<p>' . __('No news found.', 'hybrid-news-live') . '</p>';
        }

        ob_start();
        ?>
        <div class="hybrid-latest-news layout-<?php echo esc_attr($atts['layout']); ?>">
            <?php foreach ($posts as $post): ?>
                <article class="news-item">
                    <?php if ($atts['show_image'] === 'yes' && ($post->featured_image ?? '')): ?>
                        <div class="news-image">
                            <a href="<?php echo home_url('/news/' . ($post->slug ?? '')); ?>">
                                <img src="<?php echo esc_url($post->featured_image ?? ''); ?>" 
                                     alt="<?php echo esc_attr($post->title ?? ''); ?>">
                            </a>
                            <?php if ($post->is_breaking ?? false): ?>
                                <span class="breaking-badge"><?php _e('Breaking', 'hybrid-news-live'); ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="news-content">
                        <?php if ($atts['show_category'] === 'yes'): ?>
                            <div class="news-meta">
                                <span class="news-category" style="color: <?php echo esc_attr($post->category_color ?? '#000'); ?>">
                                    <?php echo esc_html($post->category_name ?? 'Uncategorized'); ?>
                                </span>
                                <?php if ($atts['show_date'] === 'yes'): ?>
                                    <span class="news-date">
                                        <?php echo date('M j, Y', strtotime($post->publish_time ?? 'now')); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        
                        <h3 class="news-title">
                            <a href="<?php echo home_url('/news/' . ($post->slug ?? '')); ?>">
                                <?php echo esc_html($post->title ?? ''); ?>
                            </a>
                        </h3>
                        
                        <?php if ($atts['show_excerpt'] === 'yes' && ($post->excerpt ?? '')): ?>
                            <p class="news-excerpt"><?php echo esc_html($post->excerpt ?? ''); ?></p>
                        <?php endif; ?>
                        
                        <div class="news-stats">
                            <span class="views"><?php echo number_format($post->view_count ?? 0); ?> <?php _e('views', 'hybrid-news-live'); ?></span>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * News grid shortcode
     */
    public function news_grid($atts) {
        $atts = shortcode_atts(array(
            'count' => 6,
            'columns' => 3,
            'category' => '',
            'featured_first' => 'no'
        ), $atts);

        $posts_handler = new Hybrid_News_Live_Posts();
        
        $args = array(
            'limit' => (int)$atts['count'],
            'status' => 'published'
        );
        
        if ($atts['category']) {
            $category = $posts_handler->get_category_by_slug($atts['category']);
            if ($category) {
                $args['category_id'] = $category->id;
            }
        }
        
        if ($atts['featured_first'] === 'yes') {
            $args['order_by'] = 'priority DESC, publish_time';
        }
        
        $posts = $posts_handler->get_posts($args);
        
        if (empty($posts)) {
            return '<p>' . __('No news found.', 'hybrid-news-live') . '</p>';
        }

        ob_start();
        ?>
        <div class="hybrid-news-grid columns-<?php echo esc_attr($atts['columns']); ?>">
            <?php foreach ($posts as $index => $post): ?>
                <article class="news-grid-item <?php echo ($index === 0 && $atts['featured_first'] === 'yes') ? 'featured' : ''; ?>">
                    <?php if ($post->featured_image): ?>
                        <div class="news-image">
                            <a href="<?php echo home_url('/news/' . $post->slug); ?>">
                                <img src="<?php echo esc_url($post->featured_image); ?>" 
                                     alt="<?php echo esc_attr($post->title); ?>">
                            </a>
                            <?php if ($post->is_breaking): ?>
                                <span class="breaking-badge"><?php _e('Breaking', 'hybrid-news-live'); ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="news-content">
                        <div class="news-meta">
                            <span class="news-category" style="color: <?php echo esc_attr($post->category_color); ?>">
                                <?php echo esc_html($post->category_name); ?>
                            </span>
                            <span class="news-date">
                                <?php echo date('M j, Y', strtotime($post->publish_time)); ?>
                            </span>
                        </div>
                        
                        <h3 class="news-title">
                            <a href="<?php echo home_url('/news/' . $post->slug); ?>">
                                <?php echo esc_html($post->title); ?>
                            </a>
                        </h3>
                        
                        <?php if ($post->excerpt): ?>
                            <p class="news-excerpt"><?php echo esc_html(wp_trim_words($post->excerpt, 15)); ?></p>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * News slider shortcode
     */
    public function news_slider($atts) {
        $atts = shortcode_atts(array(
            'count' => 5,
            'category' => '',
            'autoplay' => 'yes',
            'interval' => 3000,
        ), $atts);

        $posts_handler = new Hybrid_News_Live_Posts();
        $args = array(
            'limit' => (int)$atts['count'],
            'status' => 'published',
        );
        if ($atts['category']) {
            $category = $posts_handler->get_category_by_slug($atts['category']);
            if ($category) {
                $args['category_id'] = $category->id;
            }
        }
        $posts = $posts_handler->get_posts($args);

        ob_start();
        ?>
        <div class="hybrid-news-slider">
        <?php if ($posts): ?>
            <div class="slider-wrapper">
                <?php foreach ($posts as $post): ?>
                    <div class="slider-item">
                        <?php if ($post->featured_image): ?>
                            <img src="<?php echo esc_url($post->featured_image); ?>" alt="<?php echo esc_attr($post->title); ?>" />
                        <?php endif; ?>
                        <h3><a href="<?php echo home_url('/news/' . $post->slug); ?>"><?php echo esc_html($post->title); ?></a></h3>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p><?php _e('No news to display.', 'hybrid-news-live'); ?></p>
        <?php endif; ?>
        </div>
        <?php
        return ob_get_clean();
    }
    /**
     * Live stream shortcode
     */
    public function live_stream($atts) {
        $atts = shortcode_atts(array(
            'stream_id' => '',
            'width' => '100%',
            'height' => '400px',
            'show_chat' => 'yes',
            'autoplay' => 'no'
        ), $atts);

        if (empty($atts['stream_id'])) {
            return '<p>' . __('Stream ID is required.', 'hybrid-news-live') . '</p>';
        }

        $live_handler = new Hybrid_News_Live_Live();
        $stream = $live_handler->get_stream($atts['stream_id']);
        
        if (!$stream || $stream->status !== 'live') {
            return '<p>' . __('Stream is not available.', 'hybrid-news-live') . '</p>';
        }

        $embed_code = $live_handler->generate_embed_code($stream->stream_url, $atts['width'], $atts['height']);

        ob_start();
        ?>
        <div class="hybrid-live-stream" data-stream-id="<?php echo esc_attr($stream->id); ?>">
            <div class="stream-header">
                <h3 class="stream-title"><?php echo esc_html($stream->title); ?></h3>
                <div class="stream-status">
                    <span class="live-indicator"></span>
                    <span class="live-text"><?php _e('LIVE', 'hybrid-news-live'); ?></span>
                    <span class="viewer-count"><?php echo number_format($stream->viewer_count); ?> <?php _e('viewers', 'hybrid-news-live'); ?></span>
                </div>
            </div>
            
            <div class="stream-container">
                <div class="stream-player">
                    <?php echo $embed_code; ?>
                </div>
                
                <?php if ($atts['show_chat'] === 'yes'): ?>
                    <div class="stream-chat">
                        <div class="chat-header">
                            <h4><?php _e('Live Chat', 'hybrid-news-live'); ?></h4>
                        </div>
                        <div class="chat-messages" id="chat-messages-<?php echo $stream->id; ?>">
                            <!-- Chat messages loaded via AJAX -->
                        </div>
                        <div class="chat-input">
                            <input type="text" id="chat-input-<?php echo $stream->id; ?>" placeholder="<?php _e('Type a message...', 'hybrid-news-live'); ?>">
                            <button type="button" class="send-message" data-stream-id="<?php echo $stream->id; ?>"><?php _e('Send', 'hybrid-news-live'); ?></button>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="stream-description">
                <?php if ($stream->description): ?>
                    <p><?php echo esc_html($stream->description); ?></p>
                <?php endif; ?>
            </div>
            
            <div class="live-updates" id="live-updates-<?php echo $stream->id; ?>">
                <h4><?php _e('Live Updates', 'hybrid-news-live'); ?></h4>
                <div class="updates-list">
                    <!-- Updates loaded via AJAX -->
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Newsletter signup shortcode
     */
    public function newsletter_signup($atts) {
        $atts = shortcode_atts(array(
            'title' => 'Subscribe to our Newsletter',
            'description' => 'Get the latest news delivered to your inbox',
            'button_text' => 'Subscribe',
            'style' => 'default'
        ), $atts);

        ob_start();
        ?>
        <div class="hybrid-newsletter-signup style-<?php echo esc_attr($atts['style']); ?>">
            <div class="newsletter-content">
                <h3 class="newsletter-title"><?php echo esc_html($atts['title']); ?></h3>
                <p class="newsletter-description"><?php echo esc_html($atts['description']); ?></p>
            </div>
            
            <form class="newsletter-form" id="hybrid-newsletter-form">
                <div class="form-group">
                    <input type="text" name="name" placeholder="<?php _e('Your Name', 'hybrid-news-live'); ?>" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" placeholder="<?php _e('Your Email', 'hybrid-news-live'); ?>" required>
                </div>
                <div class="form-group">
                    <button type="submit"><?php echo esc_html($atts['button_text']); ?></button>
                </div>
                <div class="form-message" id="newsletter-message"></div>
            </form>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * User submission form shortcode
     */
    public function user_submission_form($atts) {
        $atts = shortcode_atts(array(
            'title' => 'Submit Your News',
            'categories' => '',
            'max_words' => 500
        ), $atts);

        $posts_handler = new Hybrid_News_Live_Posts();
        $categories = $posts_handler->get_categories();

        ob_start();
        ?>
        <div class="hybrid-user-submission">
            <h3><?php echo esc_html($atts['title']); ?></h3>
            
            <form class="submission-form" id="hybrid-submission-form">
                <div class="form-group">
                    <label><?php _e('Title', 'hybrid-news-live'); ?> *</label>
                    <input type="text" name="title" required maxlength="200">
                </div>
                
                <div class="form-group">
                    <label><?php _e('Category', 'hybrid-news-live'); ?></label>
                    <select name="category">
                        <option value=""><?php _e('Select Category', 'hybrid-news-live'); ?></option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo esc_attr($category->slug); ?>">
                                <?php echo esc_html($category->name); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label><?php _e('Content', 'hybrid-news-live'); ?> *</label>
                    <textarea name="content" required maxlength="<?php echo (int)$atts['max_words'] * 10; ?>" rows="8"></textarea>
                    <small><?php printf(__('Maximum %d words', 'hybrid-news-live'), $atts['max_words']); ?></small>
                </div>
                
                <div class="form-group">
                    <label><?php _e('Location', 'hybrid-news-live'); ?></label>
                    <input type="text" name="location" maxlength="100">
                </div>
                
                <div class="form-group">
                    <label><?php _e('Contact Information', 'hybrid-news-live'); ?></label>
                    <input type="text" name="contact_info" maxlength="200">
                    <small><?php _e('Optional: Phone or email for verification', 'hybrid-news-live'); ?></small>
                </div>
                
                <div class="form-group">
                    <button type="submit"><?php _e('Submit for Review', 'hybrid-news-live'); ?></button>
                </div>
                
                <div class="form-message" id="submission-message"></div>
            </form>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Category news shortcode
     */
    public function category_news($atts) {
        $atts = shortcode_atts(array(
            'category' => '',
            'count' => 5,
            'layout' => 'list',
            'show_category' => 'no'
        ), $atts);

        if (empty($atts['category'])) {
            return '<p>' . __('Category is required.', 'hybrid-news-live') . '</p>';
        }

        $posts_handler = new Hybrid_News_Live_Posts();
        $category = $posts_handler->get_category_by_slug($atts['category']);
        
        if (!$category) {
            return '<p>' . __('Category not found.', 'hybrid-news-live') . '</p>';
        }

        $args = array(
            'limit' => (int)$atts['count'],
            'category_id' => $category->id,
            'status' => 'published'
        );
        
        $posts = $posts_handler->get_posts($args);
        
        if (empty($posts)) {
            return '<p>' . __('No news found in this category.', 'hybrid-news-live') . '</p>';
        }

        ob_start();
        ?>
        <div class="hybrid-category-news layout-<?php echo esc_attr($atts['layout']); ?>" data-category="<?php echo esc_attr($atts['category']); ?>">
            <?php if ($atts['show_category'] === 'yes'): ?>
                <h3 class="category-title"><?php echo esc_html($category->name); ?></h3>
            <?php endif; ?>
            
            <div class="category-news-list">
                <?php foreach ($posts as $post): ?>
                    <article class="category-news-item">
                        <?php if ($post->featured_image): ?>
                            <div class="news-image">
                                <a href="<?php echo home_url('/news/' . $post->slug); ?>">
                                    <img src="<?php echo esc_url($post->featured_image); ?>" alt="<?php echo esc_attr($post->title); ?>">
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <div class="news-content">
                            <h4 class="news-title">
                                <a href="<?php echo home_url('/news/' . $post->slug); ?>">
                                    <?php echo esc_html($post->title); ?>
                                </a>
                            </h4>
                            
                            <?php if ($post->excerpt): ?>
                                <p class="news-excerpt"><?php echo esc_html(wp_trim_words($post->excerpt, 20)); ?></p>
                            <?php endif; ?>
                            
                            <div class="news-meta">
                                <span class="news-date"><?php echo date('M j, Y', strtotime($post->publish_time)); ?></span>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Trending news shortcode
     */
    public function trending_news($atts) {
        $atts = shortcode_atts(array(
            'count' => 8,
            'timeframe' => 'week',
            'layout' => 'list',
            'show_views' => 'yes'
        ), $atts);

        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $time_condition = '';
        switch ($atts['timeframe']) {
            case 'day':
                $time_condition = "AND p.publish_time >= DATE_SUB(NOW(), INTERVAL 1 DAY)";
                break;
            case 'week':
                $time_condition = "AND p.publish_time >= DATE_SUB(NOW(), INTERVAL 1 WEEK)";
                break;
            case 'month':
                $time_condition = "AND p.publish_time >= DATE_SUB(NOW(), INTERVAL 1 MONTH)";
                break;
            case 'year':
                $time_condition = "AND p.publish_time >= DATE_SUB(NOW(), INTERVAL 1 YEAR)";
                break;
        }

        $posts = $wpdb->get_results($wpdb->prepare("
            SELECT p.*, c.name as category_name, c.color as category_color
            FROM {$table_prefix}posts p 
            LEFT JOIN {$table_prefix}categories c ON p.category_id = c.id 
            WHERE p.status = 'published' {$time_condition}
            ORDER BY p.view_count DESC, p.publish_time DESC 
            LIMIT %d
        ", (int)$atts['count']));

        if (empty($posts)) {
            return '<p>' . __('No trending news found.', 'hybrid-news-live') . '</p>';
        }

        ob_start();
        ?>
        <div class="hybrid-trending-news layout-<?php echo esc_attr($atts['layout']); ?>" data-timeframe="<?php echo esc_attr($atts['timeframe']); ?>">
            <h3 class="trending-title"><?php _e('Trending News', 'hybrid-news-live'); ?></h3>
            
            <div class="trending-news-list">
                <?php foreach ($posts as $index => $post): ?>
                    <article class="trending-news-item">
                        <div class="trending-rank"><?php echo ($index + 1); ?></div>
                        
                        <?php if ($post->featured_image): ?>
                            <div class="news-image">
                                <a href="<?php echo home_url('/news/' . $post->slug); ?>">
                                    <img src="<?php echo esc_url($post->featured_image); ?>" alt="<?php echo esc_attr($post->title); ?>">
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <div class="news-content">
                            <h4 class="news-title">
                                <a href="<?php echo home_url('/news/' . $post->slug); ?>">
                                    <?php echo esc_html($post->title); ?>
                                </a>
                            </h4>
                            
                            <div class="news-meta">
                                <span class="news-category" style="color: <?php echo esc_attr($post->category_color); ?>">
                                    <?php echo esc_html($post->category_name); ?>
                                </span>
                                <?php if ($atts['show_views'] === 'yes'): ?>
                                    <span class="news-views"><?php echo number_format($post->view_count); ?> views</span>
                                <?php endif; ?>
                                <span class="news-date"><?php echo date('M j, Y', strtotime($post->publish_time)); ?></span>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Featured news shortcode
     */
    public function featured_news($atts) {
        $atts = shortcode_atts(array(
            'count' => 3,
            'layout' => 'card',
            'show_excerpt' => 'yes',
            'columns' => 3
        ), $atts);

        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $posts = $wpdb->get_results($wpdb->prepare("
            SELECT p.*, c.name as category_name, c.color as category_color
            FROM {$table_prefix}posts p 
            LEFT JOIN {$table_prefix}categories c ON p.category_id = c.id 
            WHERE p.status = 'published' AND p.is_featured = 1
            ORDER BY p.priority DESC, p.publish_time DESC 
            LIMIT %d
        ", (int)$atts['count']));

        if (empty($posts)) {
            return '<p>' . __('No featured news found.', 'hybrid-news-live') . '</p>';
        }

        ob_start();
        ?>
        <div class="hybrid-featured-news layout-<?php echo esc_attr($atts['layout']); ?> columns-<?php echo esc_attr($atts['columns']); ?>">
            <h3 class="featured-title"><?php _e('Featured News', 'hybrid-news-live'); ?></h3>
            
            <div class="featured-news-grid">
                <?php foreach ($posts as $post): ?>
                    <article class="featured-news-item">
                        <div class="featured-badge"><?php _e('Featured', 'hybrid-news-live'); ?></div>
                        
                        <?php if ($post->featured_image): ?>
                            <div class="news-image">
                                <a href="<?php echo home_url('/news/' . $post->slug); ?>">
                                    <img src="<?php echo esc_url($post->featured_image); ?>" alt="<?php echo esc_attr($post->title); ?>">
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <div class="news-content">
                            <div class="news-meta">
                                <span class="news-category" style="color: <?php echo esc_attr($post->category_color); ?>">
                                    <?php echo esc_html($post->category_name); ?>
                                </span>
                                <span class="news-date"><?php echo date('M j, Y', strtotime($post->publish_time)); ?></span>
                            </div>
                            
                            <h3 class="news-title">
                                <a href="<?php echo home_url('/news/' . $post->slug); ?>">
                                    <?php echo esc_html($post->title); ?>
                                </a>
                            </h3>
                            
                            <?php if ($atts['show_excerpt'] === 'yes' && $post->excerpt): ?>
                                <p class="news-excerpt"><?php echo esc_html(wp_trim_words($post->excerpt, 25)); ?></p>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Live updates shortcode
     */
    public function live_updates($atts) {
        $atts = shortcode_atts(array(
            'event_id' => '',
            'count' => 10,
            'refresh_interval' => 30
        ), $atts);

        if (empty($atts['event_id'])) {
            return '<p>' . __('Event ID is required.', 'hybrid-news-live') . '</p>';
        }

        ob_start();
        ?>
        <div class="hybrid-live-updates" data-event-id="<?php echo esc_attr($atts['event_id']); ?>" data-refresh="<?php echo esc_attr($atts['refresh_interval']); ?>">
            <div class="live-updates-header">
                <h3><?php _e('Live Updates', 'hybrid-news-live'); ?></h3>
                <span class="live-indicator"></span>
                <span class="last-updated"><?php _e('Last updated:', 'hybrid-news-live'); ?> <span class="update-time">--</span></span>
            </div>
            
            <div class="live-updates-content" id="live-updates-<?php echo esc_attr($atts['event_id']); ?>">
                <div class="loading-message"><?php _e('Loading live updates...', 'hybrid-news-live'); ?></div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Weather widget shortcode
     */
    public function weather_widget($atts) {
        $atts = shortcode_atts(array(
            'location' => 'New York',
            'units' => 'metric',
            'show_forecast' => 'yes',
            'layout' => 'compact'
        ), $atts);

        ob_start();
        ?>
        <div class="hybrid-weather-widget layout-<?php echo esc_attr($atts['layout']); ?>" data-location="<?php echo esc_attr($atts['location']); ?>" data-units="<?php echo esc_attr($atts['units']); ?>">
            <div class="weather-current">
                <div class="weather-location"><?php echo esc_html($atts['location']); ?></div>
                <div class="weather-temp">--°</div>
                <div class="weather-condition">Loading...</div>
            </div>
            
            <?php if ($atts['show_forecast'] === 'yes'): ?>
                <div class="weather-forecast">
                    <div class="forecast-loading"><?php _e('Loading forecast...', 'hybrid-news-live'); ?></div>
                </div>
            <?php endif; ?>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * News search shortcode
     */
    public function news_search($atts) {
        $atts = shortcode_atts(array(
            'placeholder' => 'Search news...',
            'live_results' => 'yes',
            'categories' => 'yes',
            'date_filter' => 'yes'
        ), $atts);

        $posts_handler = new Hybrid_News_Live_Posts();
        $categories = $posts_handler->get_categories();

        ob_start();
        ?>
        <div class="hybrid-news-search" data-live="<?php echo esc_attr($atts['live_results']); ?>">
            <form class="search-form" id="hybrid-search-form">
                <div class="search-input-group">
                    <input type="text" name="search_query" placeholder="<?php echo esc_attr($atts['placeholder']); ?>" class="search-input">
                    <button type="submit" class="search-button"><?php _e('Search', 'hybrid-news-live'); ?></button>
                </div>
                
                <div class="search-filters">
                    <?php if ($atts['categories'] === 'yes'): ?>
                        <select name="search_category" class="search-category">
                            <option value=""><?php _e('All Categories', 'hybrid-news-live'); ?></option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo esc_attr($category->slug); ?>">
                                    <?php echo esc_html($category->name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    <?php endif; ?>
                    
                    <?php if ($atts['date_filter'] === 'yes'): ?>
                        <select name="search_date" class="search-date">
                            <option value=""><?php _e('Any Time', 'hybrid-news-live'); ?></option>
                            <option value="today"><?php _e('Today', 'hybrid-news-live'); ?></option>
                            <option value="week"><?php _e('This Week', 'hybrid-news-live'); ?></option>
                            <option value="month"><?php _e('This Month', 'hybrid-news-live'); ?></option>
                        </select>
                    <?php endif; ?>
                </div>
            </form>
            
            <div class="search-results" id="search-results">
                <!-- Search results will be displayed here -->
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Social feeds shortcode
     */
    public function social_feeds($atts) {
        $atts = shortcode_atts(array(
            'platforms' => 'twitter,facebook',
            'count' => 5,
            'layout' => 'grid',
            'show_avatars' => 'yes'
        ), $atts);

        $platforms = explode(',', $atts['platforms']);

        ob_start();
        ?>
        <div class="hybrid-social-feeds layout-<?php echo esc_attr($atts['layout']); ?>" data-platforms="<?php echo esc_attr($atts['platforms']); ?>" data-count="<?php echo esc_attr($atts['count']); ?>">
            <h3 class="social-feeds-title"><?php _e('Social Media Updates', 'hybrid-news-live'); ?></h3>
            
            <div class="social-feeds-content">
                <?php foreach ($platforms as $platform): ?>
                    <div class="social-platform" data-platform="<?php echo esc_attr(trim($platform)); ?>">
                        <div class="platform-header">
                            <span class="platform-name"><?php echo esc_html(ucfirst(trim($platform))); ?></span>
                        </div>
                        <div class="platform-posts">
                            <div class="loading-message"><?php _e('Loading posts...', 'hybrid-news-live'); ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * News archive shortcode
     */
    public function news_archive($atts) {
        $atts = shortcode_atts(array(
            'category' => '',
            'date_range' => 'month',
            'layout' => 'timeline',
            'pagination' => 'yes'
        ), $atts);

        ob_start();
        ?>
        <div class="hybrid-news-archive layout-<?php echo esc_attr($atts['layout']); ?>" data-category="<?php echo esc_attr($atts['category']); ?>" data-range="<?php echo esc_attr($atts['date_range']); ?>">
            <div class="archive-header">
                <h3><?php _e('News Archive', 'hybrid-news-live'); ?></h3>
                <div class="archive-filters">
                    <select class="archive-date-filter">
                        <option value="week" <?php selected($atts['date_range'], 'week'); ?>><?php _e('This Week', 'hybrid-news-live'); ?></option>
                        <option value="month" <?php selected($atts['date_range'], 'month'); ?>><?php _e('This Month', 'hybrid-news-live'); ?></option>
                        <option value="year" <?php selected($atts['date_range'], 'year'); ?>><?php _e('This Year', 'hybrid-news-live'); ?></option>
                        <option value="all" <?php selected($atts['date_range'], 'all'); ?>><?php _e('All Time', 'hybrid-news-live'); ?></option>
                    </select>
                </div>
            </div>
            
            <div class="archive-content" id="archive-content">
                <div class="loading-message"><?php _e('Loading archive...', 'hybrid-news-live'); ?></div>
            </div>
            
            <?php if ($atts['pagination'] === 'yes'): ?>
                <div class="archive-pagination" id="archive-pagination">
                    <!-- Pagination will be loaded here -->
                </div>
            <?php endif; ?>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Poll widget shortcode
     */
    public function poll_widget($atts) {
        $atts = shortcode_atts(array(
            'poll_id' => '',
            'show_results' => 'after_vote',
            'allow_revote' => 'no',
            'chart_type' => 'bar'
        ), $atts);

        if (empty($atts['poll_id'])) {
            return '<p>' . __('Poll ID is required.', 'hybrid-news-live') . '</p>';
        }

        ob_start();
        ?>
        <div class="hybrid-poll-widget" data-poll-id="<?php echo esc_attr($atts['poll_id']); ?>" data-show-results="<?php echo esc_attr($atts['show_results']); ?>" data-chart="<?php echo esc_attr($atts['chart_type']); ?>">
            <div class="poll-content" id="poll-<?php echo esc_attr($atts['poll_id']); ?>">
                <div class="loading-message"><?php _e('Loading poll...', 'hybrid-news-live'); ?></div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * News statistics shortcode
     */
    public function news_stats($atts) {
        $atts = shortcode_atts(array(
            'period' => 'today',
            'show_charts' => 'yes',
            'metrics' => 'views,posts,comments',
            'layout' => 'dashboard'
        ), $atts);

        $metrics = explode(',', $atts['metrics']);

        ob_start();
        ?>
        <div class="hybrid-news-stats layout-<?php echo esc_attr($atts['layout']); ?>" data-period="<?php echo esc_attr($atts['period']); ?>">
            <div class="stats-header">
                <h3><?php _e('News Statistics', 'hybrid-news-live'); ?></h3>
                <select class="stats-period-filter">
                    <option value="today" <?php selected($atts['period'], 'today'); ?>><?php _e('Today', 'hybrid-news-live'); ?></option>
                    <option value="week" <?php selected($atts['period'], 'week'); ?>><?php _e('This Week', 'hybrid-news-live'); ?></option>
                    <option value="month" <?php selected($atts['period'], 'month'); ?>><?php _e('This Month', 'hybrid-news-live'); ?></option>
                    <option value="year" <?php selected($atts['period'], 'year'); ?>><?php _e('This Year', 'hybrid-news-live'); ?></option>
                </select>
            </div>
            
            <div class="stats-metrics">
                <?php foreach ($metrics as $metric): ?>
                    <div class="stat-item" data-metric="<?php echo esc_attr(trim($metric)); ?>">
                        <div class="stat-value">--</div>
                        <div class="stat-label"><?php echo esc_html(ucfirst(trim($metric))); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <?php if ($atts['show_charts'] === 'yes'): ?>
                <div class="stats-charts">
                    <canvas id="stats-chart-<?php echo uniqid(); ?>" class="stats-chart"></canvas>
                </div>
            <?php endif; ?>
        </div>
        <?php
        return ob_get_clean();
    }
}
