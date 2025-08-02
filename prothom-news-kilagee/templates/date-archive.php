<?php
/**
 * Template for displaying news archive by date
 *
 * @package HybridNewsLive
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Get date parameters
$year = (int)($_GET['year'] ?? date('Y'));
$month = (int)($_GET['month'] ?? 0);
$day = (int)($_GET['day'] ?? 0);

// Validate dates
if ($year < 2020 || $year > date('Y') + 1) {
    wp_redirect(home_url());
    exit;
}

if ($month < 0 || $month > 12) {
    $month = 0;
}

if ($day < 0 || $day > 31) {
    $day = 0;
}

$posts_handler = new Hybrid_News_Live_Posts();
$page = (int)($_GET['page'] ?? 1);
$per_page = 15;
$offset = ($page - 1) * $per_page;

// Build date range
$date_from = '';
$date_to = '';
$date_title = '';

if ($day > 0 && $month > 0) {
    // Specific day
    $date_from = sprintf('%04d-%02d-%02d', $year, $month, $day);
    $date_to = $date_from;
    $date_title = date('F j, Y', strtotime($date_from));
} elseif ($month > 0) {
    // Specific month
    $date_from = sprintf('%04d-%02d-01', $year, $month);
    $date_to = date('Y-m-t', strtotime($date_from));
    $date_title = date('F Y', strtotime($date_from));
} else {
    // Specific year
    $date_from = sprintf('%04d-01-01', $year);
    $date_to = sprintf('%04d-12-31', $year);
    $date_title = (string)$year;
}

// Get posts for this date range
$args = array(
    'status' => 'published',
    'date_from' => $date_from,
    'date_to' => $date_to,
    'limit' => $per_page,
    'offset' => $offset,
    'order_by' => 'publish_time DESC'
);

$posts = $posts_handler->get_posts($args);

// Get total count for pagination
global $wpdb;
$table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
$total_posts = $wpdb->get_var($wpdb->prepare(
    "SELECT COUNT(*) FROM {$table_prefix}posts 
     WHERE status = 'published' 
     AND DATE(publish_time) BETWEEN %s AND %s",
    $date_from, $date_to
));

$total_pages = ceil($total_posts / $per_page);

// Get archive calendar data
$calendar_data = $posts_handler->get_archive_calendar($year, $month);

get_header();
?>

<div class="hybrid-date-archive">
    <div class="container">
        <!-- Archive header -->
        <div class="archive-header">
            <h1 class="archive-title">
                <?php printf(__('News Archive: %s', 'hybrid-news-live'), esc_html($date_title)); ?>
            </h1>
            <div class="archive-stats">
                <?php printf(__('Found %d articles', 'hybrid-news-live'), number_format($total_posts)); ?>
            </div>
            
            <!-- Date navigation -->
            <div class="date-navigation">
                <?php if ($month > 0): ?>
                    <a href="<?php echo home_url('/archive/?year=' . $year); ?>" class="nav-link">
                        <i class="fas fa-arrow-left"></i> <?php printf(__('All of %d', 'hybrid-news-live'), $year); ?>
                    </a>
                <?php endif; ?>
                
                <?php if ($day > 0): ?>
                    <a href="<?php echo home_url('/archive/?year=' . $year . '&month=' . $month); ?>" class="nav-link">
                        <i class="fas fa-arrow-left"></i> <?php echo date('F Y', strtotime($date_from)); ?>
                    </a>
                <?php endif; ?>
                
                <div class="date-picker">
                    <form method="get" class="date-picker-form">
                        <select name="year" onchange="this.form.submit()">
                            <?php for ($y = date('Y'); $y >= 2020; $y--): ?>
                                <option value="<?php echo $y; ?>" <?php selected($year, $y); ?>>
                                    <?php echo $y; ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                        
                        <select name="month" onchange="this.form.submit()">
                            <option value="0"><?php _e('All Months', 'hybrid-news-live'); ?></option>
                            <?php for ($m = 1; $m <= 12; $m++): ?>
                                <option value="<?php echo $m; ?>" <?php selected($month, $m); ?>>
                                    <?php echo date('F', mktime(0, 0, 0, $m, 1)); ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </form>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Main content -->
            <div class="col-lg-8">
                <div class="archive-content">
                    <?php if ($posts): ?>
                        <!-- Timeline view -->
                        <div class="timeline-container">
                            <?php
                            $current_date = '';
                            foreach ($posts as $post):
                                $post_date = date('Y-m-d', strtotime($post->publish_time ?? 'now'));
                                
                                // Show date header if different from previous post
                                if ($post_date !== $current_date):
                                    $current_date = $post_date;
                            ?>
                                <div class="timeline-date-header">
                                    <h3><?php echo date('l, F j, Y', strtotime($post_date)); ?></h3>
                                </div>
                            <?php endif; ?>
                            
                            <article class="timeline-item">
                                <div class="timeline-marker">
                                    <div class="timeline-time">
                                        <?php echo date('g:i A', strtotime($post->publish_time ?? 'now')); ?>
                                    </div>
                                </div>
                                
                                <div class="timeline-content">
                                    <?php if ($post->featured_image): ?>
                                        <div class="timeline-image">
                                            <a href="<?php echo home_url('/news/' . ($post->slug ?? '')); ?>">
                                                <img src="<?php echo esc_url($post->featured_image); ?>" 
                                                     alt="<?php echo esc_attr($post->title ?? ''); ?>">
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="timeline-details">
                                        <div class="timeline-meta">
                                            <span class="timeline-category" style="color: <?php echo esc_attr($post->category_color ?? '#000'); ?>">
                                                <a href="<?php echo home_url('/category/' . ($post->category_slug ?? '')); ?>">
                                                    <?php echo esc_html($post->category_name ?? 'Uncategorized'); ?>
                                                </a>
                                            </span>
                                            
                                            <?php if ($post->is_breaking ?? false): ?>
                                                <span class="breaking-badge"><?php _e('Breaking', 'hybrid-news-live'); ?></span>
                                            <?php endif; ?>
                                            
                                            <?php if ($post->is_featured ?? false): ?>
                                                <span class="featured-badge"><?php _e('Featured', 'hybrid-news-live'); ?></span>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <h3 class="timeline-title">
                                            <a href="<?php echo home_url('/news/' . ($post->slug ?? '')); ?>">
                                                <?php echo esc_html($post->title ?? ''); ?>
                                            </a>
                                        </h3>
                                        
                                        <?php if ($post->excerpt): ?>
                                            <p class="timeline-excerpt">
                                                <?php echo esc_html(wp_trim_words($post->excerpt, 20)); ?>
                                            </p>
                                        <?php endif; ?>
                                        
                                        <div class="timeline-stats">
                                            <span class="views">
                                                <i class="fas fa-eye"></i>
                                                <?php echo number_format($post->view_count ?? 0); ?>
                                            </span>
                                            
                                            <?php if ($post->author_name): ?>
                                                <span class="author">
                                                    <i class="fas fa-user"></i>
                                                    <?php echo esc_html($post->author_name); ?>
                                                </span>
                                            <?php endif; ?>
                                            
                                            <a href="<?php echo home_url('/news/' . ($post->slug ?? '')); ?>" class="read-more">
                                                <?php _e('Read More', 'hybrid-news-live'); ?>
                                                <i class="fas fa-arrow-right"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </article>
                            <?php endforeach; ?>
                        </div>

                        <!-- Pagination -->
                        <?php if ($total_pages > 1): ?>
                            <div class="archive-pagination">
                                <nav aria-label="Archive pagination">
                                    <ul class="pagination">
                                        <?php if ($page > 1): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="<?php echo add_query_arg('page', ($page - 1)); ?>">
                                                    <i class="fas fa-chevron-left"></i> <?php _e('Previous', 'hybrid-news-live'); ?>
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                        
                                        <?php
                                        $start_page = max(1, $page - 2);
                                        $end_page = min($total_pages, $page + 2);
                                        
                                        for ($i = $start_page; $i <= $end_page; $i++):
                                        ?>
                                            <li class="page-item <?php echo ($i === $page) ? 'active' : ''; ?>">
                                                <a class="page-link" href="<?php echo add_query_arg('page', $i); ?>">
                                                    <?php echo $i; ?>
                                                </a>
                                            </li>
                                        <?php endfor; ?>
                                        
                                        <?php if ($page < $total_pages): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="<?php echo add_query_arg('page', ($page + 1)); ?>">
                                                    <?php _e('Next', 'hybrid-news-live'); ?> <i class="fas fa-chevron-right"></i>
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </nav>
                            </div>
                        <?php endif; ?>

                    <?php else: ?>
                        <!-- No posts found -->
                        <div class="no-posts-found">
                            <div class="no-posts-icon">
                                <i class="fas fa-calendar-times fa-3x"></i>
                            </div>
                            <h3><?php _e('No articles found', 'hybrid-news-live'); ?></h3>
                            <p><?php printf(__('No articles were published on %s.', 'hybrid-news-live'), esc_html($date_title)); ?></p>
                            
                            <div class="alternative-dates">
                                <h4><?php _e('Try these dates instead:', 'hybrid-news-live'); ?></h4>
                                <?php
                                // Get some recent dates with posts
                                $recent_dates = $wpdb->get_results(
                                    "SELECT DATE(publish_time) as post_date, COUNT(*) as post_count 
                                     FROM {$table_prefix}posts 
                                     WHERE status = 'published' 
                                     GROUP BY DATE(publish_time) 
                                     ORDER BY post_date DESC 
                                     LIMIT 5"
                                );
                                
                                if ($recent_dates):
                                ?>
                                    <div class="date-suggestions">
                                        <?php foreach ($recent_dates as $date_item): ?>
                                            <a href="<?php echo home_url('/archive/?year=' . date('Y', strtotime($date_item->post_date)) . '&month=' . date('n', strtotime($date_item->post_date)) . '&day=' . date('j', strtotime($date_item->post_date))); ?>" 
                                               class="date-suggestion">
                                                <?php echo date('F j, Y', strtotime($date_item->post_date)); ?>
                                                <span class="post-count">(<?php echo $date_item->post_count; ?> articles)</span>
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <aside class="archive-sidebar">
                    <!-- Calendar widget -->
                    <div class="sidebar-widget calendar-widget">
                        <h4><?php _e('Archive Calendar', 'hybrid-news-live'); ?></h4>
                        <div class="archive-calendar">
                            <?php echo do_shortcode('[hybrid_news_archive layout="calendar" date_range="' . $year . '-' . sprintf('%02d', $month) . '"]'); ?>
                        </div>
                    </div>
                    
                    <!-- Monthly stats -->
                    <div class="sidebar-widget stats-widget">
                        <h4><?php _e('Monthly Statistics', 'hybrid-news-live'); ?></h4>
                        <div class="monthly-stats">
                            <?php
                            $stats = $wpdb->get_results($wpdb->prepare(
                                "SELECT 
                                    YEAR(publish_time) as year,
                                    MONTH(publish_time) as month,
                                    COUNT(*) as post_count,
                                    SUM(view_count) as total_views
                                 FROM {$table_prefix}posts 
                                 WHERE status = 'published' 
                                 AND publish_time >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
                                 GROUP BY YEAR(publish_time), MONTH(publish_time)
                                 ORDER BY publish_time DESC
                                 LIMIT 12"
                            ));
                            
                            foreach ($stats as $stat):
                            ?>
                                <div class="stat-item">
                                    <a href="<?php echo home_url('/archive/?year=' . $stat->year . '&month=' . $stat->month); ?>">
                                        <div class="stat-date"><?php echo date('F Y', mktime(0, 0, 0, $stat->month, 1, $stat->year)); ?></div>
                                        <div class="stat-numbers">
                                            <span class="posts-count"><?php echo number_format($stat->post_count); ?> posts</span>
                                            <span class="views-count"><?php echo number_format($stat->total_views); ?> views</span>
                                        </div>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <!-- Popular from this period -->
                    <?php
                    $popular_posts = $posts_handler->get_posts(array(
                        'status' => 'published',
                        'date_from' => $date_from,
                        'date_to' => $date_to,
                        'order_by' => 'view_count DESC',
                        'limit' => 5
                    ));
                    
                    if ($popular_posts):
                    ?>
                        <div class="sidebar-widget popular-widget">
                            <h4><?php printf(__('Most Popular from %s', 'hybrid-news-live'), esc_html($date_title)); ?></h4>
                            <div class="popular-posts">
                                <?php foreach ($popular_posts as $popular): ?>
                                    <div class="popular-item">
                                        <?php if ($popular->featured_image): ?>
                                            <div class="popular-image">
                                                <a href="<?php echo home_url('/news/' . $popular->slug); ?>">
                                                    <img src="<?php echo esc_url($popular->featured_image); ?>" 
                                                         alt="<?php echo esc_attr($popular->title); ?>">
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <div class="popular-content">
                                            <h5>
                                                <a href="<?php echo home_url('/news/' . $popular->slug); ?>">
                                                    <?php echo esc_html($popular->title); ?>
                                                </a>
                                            </h5>
                                            <div class="popular-stats">
                                                <span class="views"><?php echo number_format($popular->view_count); ?> views</span>
                                                <span class="date"><?php echo date('M j', strtotime($popular->publish_time)); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </aside>
            </div>
        </div>
    </div>
</div>

<style>
.hybrid-date-archive {
    padding: 20px 0;
}

.archive-header {
    margin-bottom: 40px;
    padding: 30px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 10px;
    border-left: 5px solid #007cba;
}

.archive-title {
    font-size: 2.2em;
    color: #333;
    margin-bottom: 10px;
}

.archive-stats {
    color: #666;
    font-size: 1.1em;
    margin-bottom: 20px;
}

.date-navigation {
    display: flex;
    gap: 20px;
    align-items: center;
    flex-wrap: wrap;
}

.nav-link {
    color: #007cba;
    text-decoration: none;
    padding: 8px 15px;
    border: 1px solid #007cba;
    border-radius: 5px;
    transition: all 0.3s;
}

.nav-link:hover {
    background: #007cba;
    color: white;
    text-decoration: none;
}

.date-picker-form {
    display: flex;
    gap: 10px;
}

.date-picker-form select {
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
    background: white;
}

.timeline-container {
    position: relative;
}

.timeline-container::before {
    content: '';
    position: absolute;
    left: 30px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: linear-gradient(to bottom, #007cba, #e9ecef);
}

.timeline-date-header {
    margin: 30px 0 20px;
    padding-left: 70px;
}

.timeline-date-header h3 {
    color: #333;
    font-size: 1.3em;
    font-weight: 600;
    border-bottom: 2px solid #007cba;
    padding-bottom: 10px;
}

.timeline-item {
    position: relative;
    margin-bottom: 30px;
    padding-left: 70px;
}

.timeline-marker {
    position: absolute;
    left: 0;
    top: 0;
    width: 60px;
    text-align: center;
}

.timeline-marker::before {
    content: '';
    position: absolute;
    left: 29px;
    top: 5px;
    width: 12px;
    height: 12px;
    background: #007cba;
    border: 3px solid white;
    border-radius: 50%;
    box-shadow: 0 0 0 3px #007cba;
}

.timeline-time {
    font-size: 0.85em;
    color: #666;
    font-weight: 600;
    margin-top: 20px;
}

.timeline-content {
    background: white;
    border: 1px solid #eee;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    transition: transform 0.3s, box-shadow 0.3s;
}

.timeline-content:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.timeline-image {
    width: 120px;
    height: 80px;
    float: right;
    margin-left: 20px;
    margin-bottom: 10px;
    border-radius: 6px;
    overflow: hidden;
}

.timeline-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.timeline-meta {
    margin-bottom: 10px;
    display: flex;
    gap: 10px;
    align-items: center;
    font-size: 0.9em;
}

.timeline-category a {
    text-decoration: none;
    font-weight: 600;
}

.breaking-badge,
.featured-badge {
    padding: 3px 8px;
    border-radius: 12px;
    font-size: 0.75em;
    font-weight: 600;
    color: white;
    text-transform: uppercase;
}

.breaking-badge {
    background: #d32f2f;
}

.featured-badge {
    background: #ff9800;
}

.timeline-title {
    margin-bottom: 10px;
    font-size: 1.2em;
    font-weight: 600;
    line-height: 1.3;
}

.timeline-title a {
    color: #333;
    text-decoration: none;
    transition: color 0.3s;
}

.timeline-title a:hover {
    color: #007cba;
}

.timeline-excerpt {
    color: #666;
    line-height: 1.5;
    margin-bottom: 15px;
    clear: both;
}

.timeline-stats {
    display: flex;
    gap: 20px;
    align-items: center;
    font-size: 0.9em;
    color: #666;
    border-top: 1px solid #eee;
    padding-top: 15px;
}

.timeline-stats i {
    margin-right: 5px;
}

.read-more {
    color: #007cba;
    text-decoration: none;
    font-weight: 600;
    margin-left: auto;
    transition: color 0.3s;
}

.read-more:hover {
    color: #005a87;
}

.no-posts-found {
    text-align: center;
    padding: 80px 20px;
    color: #666;
}

.no-posts-icon {
    color: #ddd;
    margin-bottom: 30px;
}

.no-posts-found h3 {
    color: #333;
    margin-bottom: 15px;
}

.alternative-dates {
    margin-top: 40px;
    text-align: left;
    max-width: 400px;
    margin-left: auto;
    margin-right: auto;
}

.alternative-dates h4 {
    color: #333;
    margin-bottom: 20px;
    text-align: center;
}

.date-suggestions {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.date-suggestion {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 20px;
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    text-decoration: none;
    color: #333;
    transition: all 0.3s;
}

.date-suggestion:hover {
    background: #007cba;
    color: white;
    text-decoration: none;
}

.post-count {
    font-size: 0.9em;
    color: #666;
}

.date-suggestion:hover .post-count {
    color: rgba(255,255,255,0.8);
}

.archive-sidebar {
    padding-left: 30px;
}

.sidebar-widget {
    background: white;
    border: 1px solid #eee;
    border-radius: 8px;
    padding: 25px;
    margin-bottom: 30px;
}

.sidebar-widget h4 {
    color: #333;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #007cba;
}

.monthly-stats {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.stat-item a {
    display: block;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 6px;
    text-decoration: none;
    color: #333;
    transition: all 0.3s;
}

.stat-item a:hover {
    background: #007cba;
    color: white;
    text-decoration: none;
}

.stat-date {
    font-weight: 600;
    margin-bottom: 5px;
}

.stat-numbers {
    display: flex;
    gap: 15px;
    font-size: 0.9em;
    color: #666;
}

.stat-item a:hover .stat-numbers {
    color: rgba(255,255,255,0.9);
}

.popular-posts {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.popular-item {
    display: flex;
    gap: 12px;
}

.popular-image {
    width: 60px;
    height: 45px;
    border-radius: 4px;
    overflow: hidden;
    flex-shrink: 0;
}

.popular-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.popular-content h5 {
    font-size: 0.95em;
    line-height: 1.3;
    margin-bottom: 5px;
}

.popular-content h5 a {
    color: #333;
    text-decoration: none;
    transition: color 0.3s;
}

.popular-content h5 a:hover {
    color: #007cba;
}

.popular-stats {
    display: flex;
    gap: 10px;
    font-size: 0.8em;
    color: #666;
}

@media (max-width: 768px) {
    .archive-header {
        padding: 20px;
    }
    
    .archive-title {
        font-size: 1.8em;
    }
    
    .date-navigation {
        flex-direction: column;
        gap: 15px;
    }
    
    .timeline-container::before {
        left: 15px;
    }
    
    .timeline-item {
        padding-left: 40px;
    }
    
    .timeline-marker {
        left: -15px;
    }
    
    .timeline-marker::before {
        left: 14px;
    }
    
    .timeline-image {
        float: none;
        width: 100%;
        height: 150px;
        margin: 0 0 15px 0;
    }
    
    .timeline-stats {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    
    .read-more {
        margin-left: 0;
    }
    
    .archive-sidebar {
        padding-left: 0;
        margin-top: 30px;
    }
}
</style>

<script>
jQuery(document).ready(function($) {
    // Smooth scrolling for timeline navigation
    $('.nav-link').on('click', function(e) {
        if (this.hash !== '') {
            e.preventDefault();
            var hash = this.hash;
            $('html, body').animate({
                scrollTop: $(hash).offset().top - 100
            }, 800);
        }
    });
    
    // Auto-submit date picker when changed
    $('.date-picker-form select').on('change', function() {
        $(this).closest('form').submit();
    });
    
    // Infinite scroll for timeline (optional)
    if ($('.timeline-container').length) {
        var loading = false;
        var hasMore = <?php echo ($page < $total_pages) ? 'true' : 'false'; ?>;
        var currentPage = <?php echo $page; ?>;
        
        $(window).on('scroll', function() {
            if (!loading && hasMore && $(window).scrollTop() + $(window).height() > $(document).height() - 1000) {
                loading = true;
                currentPage++;
                
                $.ajax({
                    url: hybrid_news_ajax.ajax_url,
                    type: 'POST',
                    data: {
                        action: 'load_archive_posts',
                        nonce: hybrid_news_ajax.nonce,
                        year: <?php echo $year; ?>,
                        month: <?php echo $month; ?>,
                        day: <?php echo $day; ?>,
                        page: currentPage
                    },
                    success: function(response) {
                        if (response.success && response.data.html) {
                            $('.timeline-container').append(response.data.html);
                            hasMore = response.data.has_more;
                        } else {
                            hasMore = false;
                        }
                    },
                    error: function() {
                        hasMore = false;
                    },
                    complete: function() {
                        loading = false;
                    }
                });
            }
        });
    }
});
</script>

<?php get_footer(); ?>
