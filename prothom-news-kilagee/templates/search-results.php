<?php
/**
 * Template for displaying search results
 *
 * @package HybridNewsLive
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Get search parameters
$search_query = sanitize_text_field($_GET['q'] ?? '');
$search_category = sanitize_text_field($_GET['category'] ?? '');
$search_date = sanitize_text_field($_GET['date'] ?? '');
$page = (int)($_GET['page'] ?? 1);

if (empty($search_query)) {
    wp_redirect(home_url());
    exit;
}

$posts_handler = new Hybrid_News_Live_Posts();
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Build search arguments
$search_args = array(
    'search' => $search_query,
    'status' => 'published',
    'limit' => $per_page,
    'offset' => $offset
);

if (!empty($search_category)) {
    $category = $posts_handler->get_category_by_slug($search_category);
    if ($category) {
        $search_args['category_id'] = $category->id;
    }
}

if (!empty($search_date)) {
    switch ($search_date) {
        case 'today':
            $search_args['date_from'] = date('Y-m-d');
            break;
        case 'week':
            $search_args['date_from'] = date('Y-m-d', strtotime('-1 week'));
            break;
        case 'month':
            $search_args['date_from'] = date('Y-m-d', strtotime('-1 month'));
            break;
    }
}

// Perform search
$search_results = $posts_handler->search_posts($search_args);
$total_results = $posts_handler->count_search_results($search_args);

// Get categories for filter
$categories = $posts_handler->get_categories();

get_header();
?>

<div class="hybrid-search-results">
    <div class="container">
        <!-- Search header -->
        <div class="search-header">
            <h1 class="search-title">
                <?php printf(__('Search Results for "%s"', 'hybrid-news-live'), esc_html($search_query)); ?>
            </h1>
            <div class="search-stats">
                <?php printf(__('Found %d results', 'hybrid-news-live'), number_format($total_results)); ?>
                <?php if (!empty($search_category)): ?>
                    <span class="search-filter-info">
                        <?php printf(__('in category: %s', 'hybrid-news-live'), esc_html($search_category)); ?>
                    </span>
                <?php endif; ?>
                <?php if (!empty($search_date)): ?>
                    <span class="search-filter-info">
                        <?php printf(__('from: %s', 'hybrid-news-live'), esc_html($search_date)); ?>
                    </span>
                <?php endif; ?>
            </div>
        </div>

        <div class="row">
            <!-- Search filters sidebar -->
            <div class="col-lg-3">
                <div class="search-filters-sidebar">
                    <h4><?php _e('Refine Search', 'hybrid-news-live'); ?></h4>
                    
                    <form class="search-form" method="get">
                        <input type="hidden" name="q" value="<?php echo esc_attr($search_query); ?>">
                        
                        <!-- Search input -->
                        <div class="filter-group">
                            <label><?php _e('Search Terms', 'hybrid-news-live'); ?></label>
                            <input type="text" name="new_q" value="<?php echo esc_attr($search_query); ?>" 
                                   placeholder="<?php _e('Enter keywords...', 'hybrid-news-live'); ?>">
                        </div>
                        
                        <!-- Category filter -->
                        <div class="filter-group">
                            <label><?php _e('Category', 'hybrid-news-live'); ?></label>
                            <select name="category">
                                <option value=""><?php _e('All Categories', 'hybrid-news-live'); ?></option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo esc_attr($category->slug); ?>" 
                                            <?php selected($search_category, $category->slug); ?>>
                                        <?php echo esc_html($category->name); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <!-- Date filter -->
                        <div class="filter-group">
                            <label><?php _e('Published', 'hybrid-news-live'); ?></label>
                            <select name="date">
                                <option value=""><?php _e('Any time', 'hybrid-news-live'); ?></option>
                                <option value="today" <?php selected($search_date, 'today'); ?>><?php _e('Today', 'hybrid-news-live'); ?></option>
                                <option value="week" <?php selected($search_date, 'week'); ?>><?php _e('This week', 'hybrid-news-live'); ?></option>
                                <option value="month" <?php selected($search_date, 'month'); ?>><?php _e('This month', 'hybrid-news-live'); ?></option>
                            </select>
                        </div>
                        
                        <!-- Sort options -->
                        <div class="filter-group">
                            <label><?php _e('Sort by', 'hybrid-news-live'); ?></label>
                            <select name="sort">
                                <option value="relevance"><?php _e('Relevance', 'hybrid-news-live'); ?></option>
                                <option value="newest"><?php _e('Newest first', 'hybrid-news-live'); ?></option>
                                <option value="oldest"><?php _e('Oldest first', 'hybrid-news-live'); ?></option>
                                <option value="popular"><?php _e('Most popular', 'hybrid-news-live'); ?></option>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-block">
                            <?php _e('Update Search', 'hybrid-news-live'); ?>
                        </button>
                    </form>
                    
                    <!-- Search suggestions -->
                    <div class="search-suggestions">
                        <h5><?php _e('Search Suggestions', 'hybrid-news-live'); ?></h5>
                        <div class="suggestion-tags">
                            <?php
                            // Get popular tags/keywords
                            $popular_terms = array('breaking news', 'politics', 'sports', 'technology', 'health', 'business');
                            foreach ($popular_terms as $term):
                            ?>
                                <a href="<?php echo home_url('/search/?q=' . urlencode($term)); ?>" class="suggestion-tag">
                                    <?php echo esc_html($term); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search results -->
            <div class="col-lg-9">
                <div class="search-results-content">
                    <?php if ($search_results): ?>
                        <div class="results-list">
                            <?php foreach ($search_results as $post): ?>
                                <article class="search-result-item">
                                    <?php if ($post->featured_image): ?>
                                        <div class="result-image">
                                            <a href="<?php echo home_url('/news/' . $post->slug); ?>">
                                                <img src="<?php echo esc_url($post->featured_image); ?>" 
                                                     alt="<?php echo esc_attr($post->title); ?>">
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="result-content">
                                        <div class="result-meta">
                                            <span class="result-category" style="color: <?php echo esc_attr($post->category_color ?? '#000'); ?>">
                                                <?php echo esc_html($post->category_name ?? 'Uncategorized'); ?>
                                            </span>
                                            <span class="result-date">
                                                <?php echo date('M j, Y', strtotime($post->publish_time ?? 'now')); ?>
                                            </span>
                                            <span class="result-views">
                                                <?php echo number_format($post->view_count ?? 0); ?> <?php _e('views', 'hybrid-news-live'); ?>
                                            </span>
                                        </div>
                                        
                                        <h3 class="result-title">
                                            <a href="<?php echo home_url('/news/' . $post->slug); ?>">
                                                <?php
                                                // Highlight search terms in title
                                                $highlighted_title = str_ireplace(
                                                    $search_query,
                                                    '<mark>' . $search_query . '</mark>',
                                                    esc_html($post->title ?? '')
                                                );
                                                echo $highlighted_title;
                                                ?>
                                            </a>
                                        </h3>
                                        
                                        <p class="result-excerpt">
                                            <?php
                                            // Create excerpt and highlight search terms
                                            $excerpt = $post->excerpt ?? wp_trim_words(strip_tags($post->content ?? ''), 25);
                                            $highlighted_excerpt = str_ireplace(
                                                $search_query,
                                                '<mark>' . $search_query . '</mark>',
                                                esc_html($excerpt)
                                            );
                                            echo $highlighted_excerpt;
                                            ?>
                                        </p>
                                        
                                        <div class="result-footer">
                                            <?php if ($post->author_name): ?>
                                                <span class="result-author">
                                                    <?php _e('By', 'hybrid-news-live'); ?> <?php echo esc_html($post->author_name); ?>
                                                </span>
                                            <?php endif; ?>
                                            
                                            <a href="<?php echo home_url('/news/' . $post->slug); ?>" class="read-more">
                                                <?php _e('Read Full Article', 'hybrid-news-live'); ?> <i class="fas fa-arrow-right"></i>
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>

                        <!-- Pagination -->
                        <?php
                        $total_pages = ceil($total_results / $per_page);
                        if ($total_pages > 1):
                        ?>
                            <div class="search-pagination">
                                <nav aria-label="Search results pagination">
                                    <ul class="pagination">
                                        <?php if ($page > 1): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="<?php echo add_query_arg('page', ($page - 1)); ?>">
                                                    <i class="fas fa-chevron-left"></i> <?php _e('Previous', 'hybrid-news-live'); ?>
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                        
                                        <?php
                                        // Show page numbers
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
                                
                                <div class="pagination-info">
                                    <?php
                                    $start = ($page - 1) * $per_page + 1;
                                    $end = min($page * $per_page, $total_results);
                                    printf(__('Showing %d-%d of %d results', 'hybrid-news-live'), $start, $end, $total_results);
                                    ?>
                                </div>
                            </div>
                        <?php endif; ?>

                    <?php else: ?>
                        <!-- No results found -->
                        <div class="no-results">
                            <div class="no-results-icon">
                                <i class="fas fa-search fa-3x"></i>
                            </div>
                            <h3><?php _e('No results found', 'hybrid-news-live'); ?></h3>
                            <p><?php printf(__('Sorry, no articles matched your search for "%s".', 'hybrid-news-live'), esc_html($search_query)); ?></p>
                            
                            <div class="search-tips">
                                <h4><?php _e('Search Tips:', 'hybrid-news-live'); ?></h4>
                                <ul>
                                    <li><?php _e('Check your spelling and try again', 'hybrid-news-live'); ?></li>
                                    <li><?php _e('Try different or more general keywords', 'hybrid-news-live'); ?></li>
                                    <li><?php _e('Use fewer keywords', 'hybrid-news-live'); ?></li>
                                    <li><?php _e('Try searching in all categories', 'hybrid-news-live'); ?></li>
                                </ul>
                            </div>
                            
                            <!-- Alternative search form -->
                            <div class="alternative-search">
                                <h4><?php _e('Try a new search:', 'hybrid-news-live'); ?></h4>
                                <form class="search-form-inline" method="get">
                                    <div class="input-group">
                                        <input type="text" name="q" placeholder="<?php _e('Enter new search terms...', 'hybrid-news-live'); ?>" class="form-control">
                                        <div class="input-group-append">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-search"></i> <?php _e('Search', 'hybrid-news-live'); ?>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.hybrid-search-results {
    padding: 20px 0;
}

.search-header {
    margin-bottom: 30px;
    padding: 20px 0;
    border-bottom: 2px solid #eee;
}

.search-title {
    font-size: 2em;
    color: #333;
    margin-bottom: 10px;
}

.search-stats {
    color: #666;
    font-size: 1.1em;
}

.search-filter-info {
    margin-left: 10px;
    font-style: italic;
}

.search-filters-sidebar {
    background: white;
    padding: 25px;
    border: 1px solid #eee;
    border-radius: 8px;
    margin-bottom: 30px;
}

.search-filters-sidebar h4 {
    margin-bottom: 20px;
    color: #333;
    font-size: 1.3em;
}

.filter-group {
    margin-bottom: 20px;
}

.filter-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 600;
    color: #555;
}

.filter-group input,
.filter-group select {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 0.95em;
}

.search-suggestions {
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #eee;
}

.search-suggestions h5 {
    margin-bottom: 15px;
    color: #333;
}

.suggestion-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.suggestion-tag {
    padding: 5px 12px;
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 15px;
    text-decoration: none;
    color: #495057;
    font-size: 0.85em;
    transition: all 0.3s;
}

.suggestion-tag:hover {
    background: #007cba;
    color: white;
    text-decoration: none;
}

.results-list {
    margin-bottom: 30px;
}

.search-result-item {
    display: flex;
    background: white;
    border: 1px solid #eee;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
    transition: box-shadow 0.3s;
}

.search-result-item:hover {
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.result-image {
    width: 150px;
    height: 100px;
    margin-right: 20px;
    overflow: hidden;
    border-radius: 6px;
    flex-shrink: 0;
}

.result-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.result-content {
    flex: 1;
}

.result-meta {
    margin-bottom: 10px;
    font-size: 0.9em;
    color: #666;
}

.result-meta span {
    margin-right: 15px;
}

.result-title {
    margin-bottom: 10px;
    font-size: 1.3em;
    font-weight: 600;
    line-height: 1.3;
}

.result-title a {
    color: #333;
    text-decoration: none;
    transition: color 0.3s;
}

.result-title a:hover {
    color: #007cba;
}

.result-title mark {
    background: #fff3cd;
    padding: 2px 4px;
    border-radius: 3px;
}

.result-excerpt {
    color: #666;
    line-height: 1.5;
    margin-bottom: 15px;
}

.result-excerpt mark {
    background: #fff3cd;
    padding: 2px 4px;
    border-radius: 3px;
}

.result-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.9em;
}

.result-author {
    color: #666;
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

.search-pagination {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #eee;
}

.pagination {
    margin-bottom: 0;
}

.pagination-info {
    color: #666;
    font-size: 0.9em;
}

.no-results {
    text-align: center;
    padding: 60px 20px;
}

.no-results-icon {
    color: #ddd;
    margin-bottom: 30px;
}

.no-results h3 {
    color: #333;
    margin-bottom: 15px;
}

.no-results p {
    color: #666;
    font-size: 1.1em;
    margin-bottom: 30px;
}

.search-tips {
    text-align: left;
    max-width: 400px;
    margin: 30px auto;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 8px;
}

.search-tips h4 {
    margin-bottom: 15px;
    color: #333;
}

.search-tips ul {
    color: #666;
    line-height: 1.6;
}

.alternative-search {
    max-width: 500px;
    margin: 30px auto;
}

.alternative-search h4 {
    margin-bottom: 15px;
    color: #333;
}

@media (max-width: 768px) {
    .search-result-item {
        flex-direction: column;
    }
    
    .result-image {
        width: 100%;
        height: 200px;
        margin-right: 0;
        margin-bottom: 15px;
    }
    
    .search-pagination {
        flex-direction: column;
        gap: 15px;
    }
    
    .result-footer {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
}
</style>

<script>
jQuery(document).ready(function($) {
    // Update search when new query is entered
    $('input[name="new_q"]').on('change', function() {
        var newQuery = $(this).val();
        if (newQuery !== '<?php echo esc_js($search_query); ?>') {
            $('input[name="q"]').val(newQuery);
        }
    });
    
    // Highlight search terms on page load
    function highlightSearchTerms() {
        var searchTerm = '<?php echo esc_js($search_query); ?>';
        if (searchTerm.length > 2) {
            $('.result-content').each(function() {
                var content = $(this).html();
                var regex = new RegExp('(' + searchTerm.replace(/[-\/\\^$*+?.()|[\]{}]/g, '\\$&') + ')', 'gi');
                content = content.replace(regex, '<mark>$1</mark>');
                $(this).html(content);
            });
        }
    }
    
    // Auto-complete functionality
    $('input[name="new_q"]').on('keyup', function() {
        var query = $(this).val();
        if (query.length > 2) {
            // You can implement auto-complete suggestions here
            // This would typically make an AJAX call to get suggestions
        }
    });
});
</script>

<?php get_footer(); ?>
