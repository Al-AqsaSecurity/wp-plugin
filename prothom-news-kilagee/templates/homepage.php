<?php
/**
 * Template for displaying homepage/front page
 *
 * @package HybridNewsLive
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

$posts_handler = new Hybrid_News_Live_Posts();

// Get featured posts
$featured_posts = $posts_handler->get_posts(array(
    'is_featured' => true,
    'status' => 'published',
    'limit' => 6,
    'order_by' => 'priority DESC, publish_time DESC'
));

// Get breaking news
$breaking_posts = $posts_handler->get_posts(array(
    'is_breaking' => true,
    'status' => 'published',
    'limit' => 5,
    'order_by' => 'publish_time DESC'
));

// Get latest posts by category
$categories = $posts_handler->get_categories();
$category_posts = array();

foreach (array_slice($categories, 0, 4) as $category) {
    $category_posts[$category->slug] = $posts_handler->get_posts(array(
        'category_id' => $category->id,
        'status' => 'published',
        'limit' => 4,
        'order_by' => 'publish_time DESC'
    ));
}

get_header();
?>

<div class="hybrid-homepage">
    <!-- Breaking News Ticker -->
    <?php if ($breaking_posts): ?>
        <section class="breaking-news-section">
            <?php echo do_shortcode('[hybrid_breaking_ticker count="10" speed="50"]'); ?>
        </section>
    <?php endif; ?>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <!-- Main Featured Post -->
                    <?php if ($featured_posts): 
                        $main_post = $featured_posts[0];
                    ?>
                        <div class="hero-main-post">
                            <article class="featured-article">
                                <?php if ($main_post->featured_image): ?>
                                    <div class="featured-image">
                                        <a href="<?php echo home_url('/news/' . $main_post->slug); ?>">
                                            <img src="<?php echo esc_url($main_post->featured_image); ?>" 
                                                 alt="<?php echo esc_attr($main_post->title); ?>"
                                                 class="img-fluid">
                                        </a>
                                        <div class="featured-overlay">
                                            <div class="featured-meta">
                                                <span class="featured-category" style="color: <?php echo esc_attr($main_post->category_color ?? '#fff'); ?>">
                                                    <?php echo esc_html($main_post->category_name ?? ''); ?>
                                                </span>
                                                <span class="featured-date">
                                                    <?php echo date('M j, Y', strtotime($main_post->publish_time ?? 'now')); ?>
                                                </span>
                                            </div>
                                            <h2 class="featured-title">
                                                <a href="<?php echo home_url('/news/' . $main_post->slug); ?>">
                                                    <?php echo esc_html($main_post->title ?? ''); ?>
                                                </a>
                                            </h2>
                                            <?php if ($main_post->excerpt): ?>
                                                <p class="featured-excerpt">
                                                    <?php echo esc_html(wp_trim_words($main_post->excerpt, 25)); ?>
                                                </p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </article>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="col-lg-4">
                    <!-- Secondary Featured Posts -->
                    <div class="hero-sidebar">
                        <h3 class="sidebar-title"><?php _e('Featured Stories', 'hybrid-news-live'); ?></h3>
                        <div class="featured-sidebar-posts">
                            <?php 
                            if (count($featured_posts) > 1):
                                for ($i = 1; $i < min(4, count($featured_posts)); $i++):
                                    $post = $featured_posts[$i];
                            ?>
                                <article class="sidebar-post">
                                    <?php if ($post->featured_image): ?>
                                        <div class="sidebar-image">
                                            <a href="<?php echo home_url('/news/' . $post->slug); ?>">
                                                <img src="<?php echo esc_url($post->featured_image); ?>" 
                                                     alt="<?php echo esc_attr($post->title); ?>">
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="sidebar-content">
                                        <div class="sidebar-meta">
                                            <span class="sidebar-category" style="color: <?php echo esc_attr($post->category_color ?? '#000'); ?>">
                                                <?php echo esc_html($post->category_name ?? ''); ?>
                                            </span>
                                            <span class="sidebar-date">
                                                <?php echo date('M j', strtotime($post->publish_time ?? 'now')); ?>
                                            </span>
                                        </div>
                                        
                                        <h4 class="sidebar-title">
                                            <a href="<?php echo home_url('/news/' . $post->slug); ?>">
                                                <?php echo esc_html($post->title ?? ''); ?>
                                            </a>
                                        </h4>
                                    </div>
                                </article>
                            <?php 
                                endfor;
                            endif; 
                            ?>
                        </div>
                        
                        <!-- Live Updates Widget -->
                        <div class="live-updates-widget">
                            <?php echo do_shortcode('[hybrid_live_updates event_id="1" count="3"]'); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- News Categories Section -->
    <section class="categories-section">
        <div class="container">
            <div class="row">
                <?php foreach ($category_posts as $cat_slug => $posts): 
                    if (empty($posts)) continue;
                    
                    $category = null;
                    foreach ($categories as $cat) {
                        if ($cat->slug === $cat_slug) {
                            $category = $cat;
                            break;
                        }
                    }
                    
                    if (!$category) continue;
                ?>
                    <div class="col-lg-6 col-md-6">
                        <div class="category-section">
                            <div class="category-header">
                                <h3 class="category-title" style="border-left-color: <?php echo esc_attr($category->color ?? '#007cba'); ?>">
                                    <a href="<?php echo home_url('/category/' . $category->slug); ?>">
                                        <?php echo esc_html($category->name ?? ''); ?>
                                    </a>
                                </h3>
                                <a href="<?php echo home_url('/category/' . $category->slug); ?>" class="view-all">
                                    <?php _e('View All', 'hybrid-news-live'); ?> <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                            
                            <div class="category-posts">
                                <?php foreach ($posts as $index => $post): ?>
                                    <article class="category-post <?php echo ($index === 0) ? 'featured' : 'secondary'; ?>">
                                        <?php if ($post->featured_image): ?>
                                            <div class="post-image">
                                                <a href="<?php echo home_url('/news/' . $post->slug); ?>">
                                                    <img src="<?php echo esc_url($post->featured_image); ?>" 
                                                         alt="<?php echo esc_attr($post->title); ?>">
                                                </a>
                                                
                                                <?php if ($post->is_breaking): ?>
                                                    <span class="breaking-badge"><?php _e('Breaking', 'hybrid-news-live'); ?></span>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <div class="post-content">
                                            <div class="post-meta">
                                                <span class="post-date">
                                                    <?php echo date('M j, Y', strtotime($post->publish_time ?? 'now')); ?>
                                                </span>
                                                <span class="post-views">
                                                    <?php echo number_format($post->view_count ?? 0); ?> <?php _e('views', 'hybrid-news-live'); ?>
                                                </span>
                                            </div>
                                            
                                            <h4 class="post-title">
                                                <a href="<?php echo home_url('/news/' . $post->slug); ?>">
                                                    <?php echo esc_html($post->title ?? ''); ?>
                                                </a>
                                            </h4>
                                            
                                            <?php if ($index === 0 && $post->excerpt): ?>
                                                <p class="post-excerpt">
                                                    <?php echo esc_html(wp_trim_words($post->excerpt, 15)); ?>
                                                </p>
                                            <?php endif; ?>
                                        </div>
                                    </article>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Trending and Popular Section -->
    <section class="trending-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <!-- Trending News -->
                    <div class="trending-widget">
                        <h3 class="widget-title"><?php _e('Trending Now', 'hybrid-news-live'); ?></h3>
                        <?php echo do_shortcode('[hybrid_trending_news count="6" timeframe="week" layout="grid"]'); ?>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <!-- Most Popular -->
                    <div class="popular-widget">
                        <h3 class="widget-title"><?php _e('Most Popular', 'hybrid-news-live'); ?></h3>
                        <?php echo do_shortcode('[hybrid_trending_news count="5" timeframe="month" layout="list" show_views="yes"]'); ?>
                    </div>
                    
                    <!-- Newsletter Signup -->
                    <div class="newsletter-widget">
                        <?php echo do_shortcode('[hybrid_newsletter_signup title="Stay Updated" description="Get the latest news delivered to your inbox"]'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Latest News Grid -->
    <section class="latest-section">
        <div class="container">
            <div class="section-header">
                <h3 class="section-title"><?php _e('Latest News', 'hybrid-news-live'); ?></h3>
                <a href="<?php echo home_url('/archive'); ?>" class="view-all-link">
                    <?php _e('View All News', 'hybrid-news-live'); ?> <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <?php echo do_shortcode('[hybrid_news_grid count="12" columns="4" featured_first="yes"]'); ?>
        </div>
    </section>

    <!-- Live Stream Section -->
    <?php
    $live_handler = new Hybrid_News_Live_Live();
    $active_streams = $live_handler->get_active_streams();
    
    if ($active_streams):
    ?>
        <section class="live-stream-section">
            <div class="container">
                <div class="section-header">
                    <h3 class="section-title">
                        <span class="live-indicator"></span>
                        <?php _e('Live Now', 'hybrid-news-live'); ?>
                    </h3>
                </div>
                
                <div class="live-streams-grid">
                    <?php foreach (array_slice($active_streams, 0, 2) as $stream): ?>
                        <div class="live-stream-card">
                            <?php echo do_shortcode('[hybrid_live_stream stream_id="' . $stream->id . '" height="300px" show_chat="no"]'); ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Additional Widgets Section -->
    <section class="widgets-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <!-- Weather Widget -->
                    <div class="weather-widget">
                        <?php echo do_shortcode('[hybrid_weather_widget location="Dhaka" units="metric" show_forecast="yes"]'); ?>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <!-- Social Feeds -->
                    <div class="social-widget">
                        <?php echo do_shortcode('[hybrid_social_feeds platforms="twitter,facebook" count="3" layout="list"]'); ?>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <!-- News Statistics -->
                    <div class="stats-widget">
                        <?php echo do_shortcode('[hybrid_news_stats period="today" show_charts="no" metrics="views,posts,comments"]'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
.hybrid-homepage {
    padding: 0;
}

.breaking-news-section {
    margin-bottom: 20px;
}

.hero-section {
    padding: 30px 0;
    background: #f8f9fa;
}

.hero-main-post {
    margin-bottom: 30px;
}

.featured-article {
    position: relative;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.featured-image {
    position: relative;
    height: 400px;
    overflow: hidden;
}

.featured-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
}

.featured-article:hover .featured-image img {
    transform: scale(1.05);
}

.featured-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(transparent, rgba(0,0,0,0.8));
    padding: 40px 30px 30px;
    color: white;
}

.featured-meta {
    margin-bottom: 15px;
    display: flex;
    gap: 15px;
    align-items: center;
    font-size: 0.9em;
}

.featured-category {
    background: rgba(255,255,255,0.2);
    padding: 5px 12px;
    border-radius: 15px;
    font-weight: 600;
}

.featured-title {
    font-size: 1.8em;
    font-weight: 700;
    margin-bottom: 10px;
    line-height: 1.2;
}

.featured-title a {
    color: white;
    text-decoration: none;
    transition: color 0.3s;
}

.featured-title a:hover {
    color: #ffd700;
}

.featured-excerpt {
    font-size: 1.1em;
    line-height: 1.5;
    opacity: 0.9;
}

.hero-sidebar {
    padding-left: 20px;
}

.sidebar-title {
    font-size: 1.3em;
    color: #333;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 3px solid #007cba;
}

.featured-sidebar-posts {
    margin-bottom: 30px;
}

.sidebar-post {
    display: flex;
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid #eee;
}

.sidebar-image {
    width: 80px;
    height: 60px;
    margin-right: 15px;
    border-radius: 6px;
    overflow: hidden;
    flex-shrink: 0;
}

.sidebar-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.sidebar-content {
    flex: 1;
}

.sidebar-meta {
    margin-bottom: 8px;
    font-size: 0.8em;
    display: flex;
    gap: 10px;
    align-items: center;
}

.sidebar-category {
    font-weight: 600;
}

.sidebar-date {
    color: #666;
}

.sidebar-title {
    font-size: 0.95em;
    line-height: 1.3;
    margin-bottom: 0;
}

.sidebar-title a {
    color: #333;
    text-decoration: none;
    transition: color 0.3s;
}

.sidebar-title a:hover {
    color: #007cba;
}

.live-updates-widget {
    background: white;
    border: 1px solid #eee;
    border-radius: 8px;
    padding: 20px;
}

.categories-section {
    padding: 40px 0;
    background: white;
}

.category-section {
    margin-bottom: 40px;
    background: #f8f9fa;
    border-radius: 10px;
    padding: 25px;
    border: 1px solid #eee;
}

.category-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #eee;
}

.category-title {
    font-size: 1.3em;
    font-weight: 600;
    margin-bottom: 0;
    padding-left: 15px;
    border-left: 4px solid #007cba;
}

.category-title a {
    color: #333;
    text-decoration: none;
    transition: color 0.3s;
}

.category-title a:hover {
    color: #007cba;
}

.view-all {
    color: #007cba;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9em;
    transition: color 0.3s;
}

.view-all:hover {
    color: #005a87;
    text-decoration: none;
}

.category-posts {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.category-post.featured {
    grid-column: 1 / -1;
}

.category-post {
    background: white;
    border: 1px solid #eee;
    border-radius: 8px;
    overflow: hidden;
    transition: transform 0.3s, box-shadow 0.3s;
}

.category-post:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.category-post.featured {
    display: flex;
}

.category-post.featured .post-image {
    width: 40%;
    height: 200px;
}

.category-post.secondary .post-image {
    height: 120px;
}

.post-image {
    position: relative;
    overflow: hidden;
}

.post-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
}

.category-post:hover .post-image img {
    transform: scale(1.05);
}

.breaking-badge {
    position: absolute;
    top: 8px;
    right: 8px;
    background: #d32f2f;
    color: white;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 0.7em;
    font-weight: 600;
    text-transform: uppercase;
    animation: pulse 2s infinite;
}

.post-content {
    padding: 15px;
    flex: 1;
}

.post-meta {
    margin-bottom: 10px;
    font-size: 0.8em;
    color: #666;
    display: flex;
    gap: 10px;
}

.post-title {
    font-size: 1em;
    font-weight: 600;
    line-height: 1.3;
    margin-bottom: 8px;
}

.category-post.featured .post-title {
    font-size: 1.2em;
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
    font-size: 0.9em;
    color: #666;
    line-height: 1.4;
}

.trending-section {
    padding: 40px 0;
    background: #f8f9fa;
}

.trending-widget,
.popular-widget,
.newsletter-widget {
    background: white;
    border: 1px solid #eee;
    border-radius: 10px;
    padding: 25px;
    margin-bottom: 30px;
}

.widget-title {
    font-size: 1.3em;
    color: #333;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 3px solid #007cba;
}

.latest-section {
    padding: 40px 0;
    background: white;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 15px;
    border-bottom: 2px solid #eee;
}

.section-title {
    font-size: 1.5em;
    color: #333;
    font-weight: 600;
    margin-bottom: 0;
}

.view-all-link {
    color: #007cba;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s;
}

.view-all-link:hover {
    color: #005a87;
    text-decoration: none;
}

.live-stream-section {
    padding: 40px 0;
    background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
    color: white;
}

.live-stream-section .section-title {
    color: white;
    display: flex;
    align-items: center;
    gap: 10px;
}

.live-indicator {
    width: 12px;
    height: 12px;
    background: #ff4444;
    border-radius: 50%;
    animation: pulse 2s infinite;
}

.live-streams-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 30px;
}

.live-stream-card {
    background: rgba(255,255,255,0.1);
    border-radius: 10px;
    padding: 20px;
    backdrop-filter: blur(10px);
}

.widgets-section {
    padding: 40px 0;
    background: #f8f9fa;
}

.weather-widget,
.social-widget,
.stats-widget {
    background: white;
    border: 1px solid #eee;
    border-radius: 10px;
    padding: 25px;
    margin-bottom: 30px;
    height: 300px;
    overflow: hidden;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

@media (max-width: 768px) {
    .hero-sidebar {
        padding-left: 0;
        margin-top: 30px;
    }
    
    .featured-overlay {
        padding: 20px;
    }
    
    .featured-title {
        font-size: 1.4em;
    }
    
    .category-posts {
        grid-template-columns: 1fr;
    }
    
    .category-post.featured {
        flex-direction: column;
    }
    
    .category-post.featured .post-image {
        width: 100%;
        height: 200px;
    }
    
    .section-header {
        flex-direction: column;
        gap: 15px;
        align-items: flex-start;
    }
    
    .live-streams-grid {
        grid-template-columns: 1fr;
    }
    
    .sidebar-post {
        flex-direction: column;
    }
    
    .sidebar-image {
        width: 100%;
        height: 120px;
        margin-right: 0;
        margin-bottom: 10px;
    }
}
</style>

<script>
jQuery(document).ready(function($) {
    // Auto-refresh breaking news
    function refreshBreakingNews() {
        $.ajax({
            url: hybrid_news_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'get_breaking_news',
                nonce: hybrid_news_ajax.nonce
            },
            success: function(response) {
                if (response.success && response.data.html) {
                    $('.breaking-news-section').html(response.data.html);
                }
            }
        });
    }
    
    // Refresh breaking news every 2 minutes
    setInterval(refreshBreakingNews, 120000);
    
    // Lazy loading for images
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });
        
        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });
    }
    
    // Smooth scrolling for anchor links
    $('a[href^="#"]').on('click', function(e) {
        e.preventDefault();
        const target = $(this.getAttribute('href'));
        if (target.length) {
            $('html, body').animate({
                scrollTop: target.offset().top - 100
            }, 800);
        }
    });
    
    // Auto-refresh live updates
    setInterval(function() {
        $('.live-updates-widget').find('[data-event-id]').each(function() {
            const eventId = $(this).data('event-id');
            $.ajax({
                url: hybrid_news_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'get_live_updates',
                    nonce: hybrid_news_ajax.nonce,
                    event_id: eventId
                },
                success: function(response) {
                    if (response.success && response.data.html) {
                        $('#live-updates-' + eventId).html(response.data.html);
                    }
                }
            });
        });
    }, 30000); // Refresh every 30 seconds
});
</script>

<?php get_footer(); ?>
