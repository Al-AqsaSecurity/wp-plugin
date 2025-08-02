<?php
/**
 * Template for displaying news category archive
 *
 * @package HybridNewsLive
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Get category slug from URL
$category_slug = get_query_var('category_slug', '');
if (empty($category_slug)) {
    $category_slug = $_GET['category'] ?? '';
}

if (empty($category_slug)) {
    wp_redirect(home_url());
    exit;
}

$posts_handler = new Hybrid_News_Live_Posts();
$category = $posts_handler->get_category_by_slug($category_slug);

if (!$category) {
    wp_redirect(home_url());
    exit;
}

// Pagination
$page = (int)($_GET['page'] ?? 1);
$per_page = 12;
$offset = ($page - 1) * $per_page;

// Get posts for this category
$posts = $posts_handler->get_posts(array(
    'category_id' => $category->id,
    'status' => 'published',
    'limit' => $per_page,
    'offset' => $offset
));

// Get total count for pagination
global $wpdb;
$table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
$total_posts = $wpdb->get_var($wpdb->prepare(
    "SELECT COUNT(*) FROM {$table_prefix}posts WHERE category_id = %d AND status = 'published'",
    $category->id
));

$total_pages = ceil($total_posts / $per_page);

get_header();
?>

<div class="hybrid-category-archive">
    <div class="container">
        <!-- Category header -->
        <div class="category-header">
            <div class="category-info">
                <h1 class="category-title" style="color: <?php echo esc_attr($category->color ?? '#000'); ?>">
                    <?php echo esc_html($category->name ?? ''); ?>
                </h1>
                <?php if ($category->description): ?>
                    <p class="category-description"><?php echo esc_html($category->description); ?></p>
                <?php endif; ?>
                <div class="category-stats">
                    <span class="post-count"><?php echo number_format($total_posts); ?> <?php _e('articles', 'hybrid-news-live'); ?></span>
                </div>
            </div>
            
            <!-- Category filters -->
            <div class="category-filters">
                <div class="filter-group">
                    <label><?php _e('Sort by:', 'hybrid-news-live'); ?></label>
                    <select class="sort-filter" data-category="<?php echo esc_attr($category_slug); ?>">
                        <option value="newest"><?php _e('Newest First', 'hybrid-news-live'); ?></option>
                        <option value="oldest"><?php _e('Oldest First', 'hybrid-news-live'); ?></option>
                        <option value="popular"><?php _e('Most Popular', 'hybrid-news-live'); ?></option>
                        <option value="trending"><?php _e('Trending', 'hybrid-news-live'); ?></option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label><?php _e('Time period:', 'hybrid-news-live'); ?></label>
                    <select class="time-filter" data-category="<?php echo esc_attr($category_slug); ?>">
                        <option value="all"><?php _e('All Time', 'hybrid-news-live'); ?></option>
                        <option value="today"><?php _e('Today', 'hybrid-news-live'); ?></option>
                        <option value="week"><?php _e('This Week', 'hybrid-news-live'); ?></option>
                        <option value="month"><?php _e('This Month', 'hybrid-news-live'); ?></option>
                    </select>
                </div>
                
                <div class="view-toggle">
                    <button class="view-btn active" data-view="grid">
                        <i class="fas fa-th"></i>
                    </button>
                    <button class="view-btn" data-view="list">
                        <i class="fas fa-list"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Featured posts for this category -->
        <?php
        $featured_posts = $posts_handler->get_posts(array(
            'category_id' => $category->id,
            'status' => 'published',
            'is_featured' => true,
            'limit' => 3
        ));
        
        if ($featured_posts): 
        ?>
            <div class="featured-section">
                <h3><?php _e('Featured in', 'hybrid-news-live'); ?> <?php echo esc_html($category->name); ?></h3>
                <div class="featured-posts-grid">
                    <?php foreach ($featured_posts as $post): ?>
                        <article class="featured-post-item">
                            <?php if ($post->featured_image): ?>
                                <div class="post-image">
                                    <a href="<?php echo home_url('/news/' . $post->slug); ?>">
                                        <img src="<?php echo esc_url($post->featured_image); ?>" 
                                             alt="<?php echo esc_attr($post->title); ?>">
                                    </a>
                                    <div class="featured-badge"><?php _e('Featured', 'hybrid-news-live'); ?></div>
                                </div>
                            <?php endif; ?>
                            
                            <div class="post-content">
                                <h4 class="post-title">
                                    <a href="<?php echo home_url('/news/' . $post->slug); ?>">
                                        <?php echo esc_html($post->title); ?>
                                    </a>
                                </h4>
                                
                                <?php if ($post->excerpt): ?>
                                    <p class="post-excerpt"><?php echo esc_html(wp_trim_words($post->excerpt, 20)); ?></p>
                                <?php endif; ?>
                                
                                <div class="post-meta">
                                    <span class="post-date"><?php echo date('M j, Y', strtotime($post->publish_time)); ?></span>
                                    <span class="post-views"><?php echo number_format($post->view_count); ?> views</span>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Main posts grid -->
        <div class="posts-section">
            <div class="posts-grid view-grid" id="posts-container">
                <?php if ($posts): ?>
                    <?php foreach ($posts as $post): ?>
                        <article class="post-item">
                            <?php if ($post->featured_image): ?>
                                <div class="post-image">
                                    <a href="<?php echo home_url('/news/' . $post->slug); ?>">
                                        <img src="<?php echo esc_url($post->featured_image); ?>" 
                                             alt="<?php echo esc_attr($post->title); ?>">
                                    </a>
                                    
                                    <?php if ($post->is_breaking): ?>
                                        <span class="breaking-badge"><?php _e('Breaking', 'hybrid-news-live'); ?></span>
                                    <?php endif; ?>
                                    
                                    <?php if ($post->is_featured): ?>
                                        <span class="featured-badge"><?php _e('Featured', 'hybrid-news-live'); ?></span>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="post-content">
                                <div class="post-meta">
                                    <span class="post-date">
                                        <i class="fas fa-clock"></i>
                                        <?php echo date('M j, Y', strtotime($post->publish_time)); ?>
                                    </span>
                                    <span class="post-views">
                                        <i class="fas fa-eye"></i>
                                        <?php echo number_format($post->view_count); ?>
                                    </span>
                                </div>
                                
                                <h3 class="post-title">
                                    <a href="<?php echo home_url('/news/' . $post->slug); ?>">
                                        <?php echo esc_html($post->title); ?>
                                    </a>
                                </h3>
                                
                                <?php if ($post->excerpt): ?>
                                    <p class="post-excerpt"><?php echo esc_html(wp_trim_words($post->excerpt, 15)); ?></p>
                                <?php endif; ?>
                                
                                <div class="post-footer">
                                    <?php if ($post->author_name): ?>
                                        <span class="post-author">
                                            <i class="fas fa-user"></i>
                                            <?php echo esc_html($post->author_name); ?>
                                        </span>
                                    <?php endif; ?>
                                    
                                    <a href="<?php echo home_url('/news/' . $post->slug); ?>" class="read-more">
                                        <?php _e('Read More', 'hybrid-news-live'); ?> <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-posts">
                        <i class="fas fa-newspaper fa-3x"></i>
                        <h3><?php _e('No articles found', 'hybrid-news-live'); ?></h3>
                        <p><?php _e('There are no articles in this category yet.', 'hybrid-news-live'); ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Load more button -->
            <?php if ($total_pages > 1): ?>
                <div class="load-more-section">
                    <?php if ($page < $total_pages): ?>
                        <button class="btn btn-primary load-more-btn" 
                                data-category="<?php echo esc_attr($category_slug); ?>" 
                                data-page="<?php echo ($page + 1); ?>">
                            <?php _e('Load More Articles', 'hybrid-news-live'); ?>
                        </button>
                    <?php endif; ?>
                    
                    <div class="pagination-info">
                        <?php printf(
                            __('Showing %d-%d of %d articles', 'hybrid-news-live'),
                            (($page - 1) * $per_page + 1),
                            min($page * $per_page, $total_posts),
                            $total_posts
                        ); ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.hybrid-category-archive {
    padding: 20px 0;
}

.category-header {
    margin-bottom: 40px;
    padding: 30px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 10px;
    border-left: 5px solid <?php echo esc_attr($category->color ?? '#007cba'); ?>;
}

.category-info {
    margin-bottom: 20px;
}

.category-title {
    font-size: 2.5em;
    font-weight: 700;
    margin-bottom: 10px;
}

.category-description {
    font-size: 1.1em;
    color: #666;
    margin-bottom: 15px;
    line-height: 1.6;
}

.category-stats {
    font-size: 0.95em;
    color: #555;
}

.category-filters {
    display: flex;
    gap: 20px;
    align-items: center;
    flex-wrap: wrap;
}

.filter-group {
    display: flex;
    align-items: center;
    gap: 8px;
}

.filter-group label {
    font-weight: 600;
    color: #555;
    margin-bottom: 0;
}

.filter-group select {
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
    background: white;
}

.view-toggle {
    display: flex;
    gap: 5px;
    margin-left: auto;
}

.view-btn {
    padding: 8px 12px;
    border: 1px solid #ddd;
    background: white;
    cursor: pointer;
    border-radius: 5px;
    color: #666;
    transition: all 0.3s;
}

.view-btn.active,
.view-btn:hover {
    background: #007cba;
    color: white;
    border-color: #007cba;
}

.featured-section {
    margin-bottom: 40px;
}

.featured-section h3 {
    margin-bottom: 20px;
    color: #333;
    font-size: 1.5em;
    font-weight: 600;
}

.featured-posts-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
}

.featured-post-item {
    background: white;
    border: 1px solid #eee;
    border-radius: 10px;
    overflow: hidden;
    transition: transform 0.3s, box-shadow 0.3s;
}

.featured-post-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.posts-grid.view-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 25px;
}

.posts-grid.view-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.posts-grid.view-list .post-item {
    display: flex;
    background: white;
    border: 1px solid #eee;
    border-radius: 10px;
    overflow: hidden;
}

.posts-grid.view-list .post-image {
    width: 200px;
    height: 150px;
    flex-shrink: 0;
}

.posts-grid.view-list .post-content {
    flex: 1;
    padding: 20px;
}

.post-item {
    background: white;
    border: 1px solid #eee;
    border-radius: 10px;
    overflow: hidden;
    transition: transform 0.3s, box-shadow 0.3s;
}

.post-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.post-image {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.post-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
}

.post-item:hover .post-image img {
    transform: scale(1.05);
}

.breaking-badge,
.featured-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 0.8em;
    font-weight: 600;
    color: white;
    text-transform: uppercase;
}

.breaking-badge {
    background: #d32f2f;
    animation: pulse 2s infinite;
}

.featured-badge {
    background: #ff9800;
}

.post-content {
    padding: 20px;
}

.post-meta {
    display: flex;
    gap: 15px;
    margin-bottom: 12px;
    font-size: 0.85em;
    color: #666;
}

.post-meta i {
    margin-right: 5px;
}

.post-title {
    margin-bottom: 12px;
    font-size: 1.2em;
    font-weight: 600;
    line-height: 1.3;
}

.post-title a {
    color: #333;
    text-decoration: none;
    transition: color 0.3s;
}

.post-title a:hover {
    color: #007cba;
}

.post-excerpt {
    color: #666;
    line-height: 1.5;
    margin-bottom: 15px;
    font-size: 0.95em;
}

.post-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: auto;
    font-size: 0.9em;
}

.post-author {
    color: #666;
}

.post-author i {
    margin-right: 5px;
}

.read-more {
    color: #007cba;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s;
}

.read-more:hover {
    color: #005a87;
}

.no-posts {
    text-align: center;
    padding: 60px 20px;
    color: #666;
    grid-column: 1 / -1;
}

.no-posts i {
    color: #ddd;
    margin-bottom: 20px;
}

.load-more-section {
    margin-top: 40px;
    text-align: center;
}

.load-more-btn {
    padding: 12px 30px;
    font-size: 1.1em;
    margin-bottom: 20px;
}

.pagination-info {
    color: #666;
    font-size: 0.9em;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.7; }
}

@media (max-width: 768px) {
    .category-header {
        padding: 20px;
    }
    
    .category-title {
        font-size: 1.8em;
    }
    
    .category-filters {
        flex-direction: column;
        align-items: stretch;
        gap: 15px;
    }
    
    .view-toggle {
        margin-left: 0;
        justify-content: center;
    }
    
    .featured-posts-grid {
        grid-template-columns: 1fr;
    }
    
    .posts-grid.view-grid {
        grid-template-columns: 1fr;
    }
    
    .posts-grid.view-list .post-item {
        flex-direction: column;
    }
    
    .posts-grid.view-list .post-image {
        width: 100%;
        height: 200px;
    }
}
</style>

<script>
jQuery(document).ready(function($) {
    // View toggle
    $('.view-btn').on('click', function() {
        var view = $(this).data('view');
        $('.view-btn').removeClass('active');
        $(this).addClass('active');
        
        $('#posts-container').removeClass('view-grid view-list').addClass('view-' + view);
    });
    
    // Sort and time filters
    $('.sort-filter, .time-filter').on('change', function() {
        var category = $(this).data('category');
        var sort = $('.sort-filter').val();
        var time = $('.time-filter').val();
        
        loadCategoryPosts(category, 1, sort, time);
    });
    
    // Load more posts
    $('.load-more-btn').on('click', function() {
        var btn = $(this);
        var category = btn.data('category');
        var page = btn.data('page');
        var sort = $('.sort-filter').val();
        var time = $('.time-filter').val();
        
        loadCategoryPosts(category, page, sort, time, true);
    });
    
    function loadCategoryPosts(category, page, sort, time, append) {
        append = append || false;
        
        $.ajax({
            url: hybrid_news_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'load_category_posts',
                nonce: hybrid_news_ajax.nonce,
                category: category,
                page: page,
                sort: sort,
                time: time
            },
            beforeSend: function() {
                if (!append) {
                    $('#posts-container').html('<div class="loading-posts"><i class="fas fa-spinner fa-spin fa-2x"></i><p><?php _e("Loading posts...", "hybrid-news-live"); ?></p></div>');
                } else {
                    $('.load-more-btn').prop('disabled', true).text('<?php _e("Loading...", "hybrid-news-live"); ?>');
                }
            },
            success: function(response) {
                if (response.success) {
                    if (append) {
                        $('#posts-container').append(response.data.html);
                        $('.load-more-btn').data('page', page + 1);
                        
                        if (!response.data.has_more) {
                            $('.load-more-btn').hide();
                        }
                    } else {
                        $('#posts-container').html(response.data.html);
                    }
                }
            },
            error: function() {
                if (!append) {
                    $('#posts-container').html('<div class="error-loading"><p><?php _e("Error loading posts. Please try again.", "hybrid-news-live"); ?></p></div>');
                }
            },
            complete: function() {
                $('.load-more-btn').prop('disabled', false).text('<?php _e("Load More Articles", "hybrid-news-live"); ?>');
            }
        });
    }
});
</script>

<?php get_footer(); ?>
