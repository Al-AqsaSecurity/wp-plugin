<?php
/**
 * Template for displaying single news post
 *
 * @package HybridNewsLive
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

get_header();

// Get post slug from URL
$slug = get_query_var('news_slug', '');
if (empty($slug)) {
    $slug = $_GET['slug'] ?? '';
}

if (empty($slug)) {
    wp_redirect(home_url());
    exit;
}

$posts_handler = new Hybrid_News_Live_Posts();
$post = $posts_handler->get_post_by_slug($slug);

if (!$post || $post->status !== 'published') {
    wp_redirect(home_url());
    exit;
}

// Update view count
$posts_handler->increment_view_count($post->id);

// Get related posts
$related_posts = $posts_handler->get_posts(array(
    'category_id' => $post->category_id,
    'exclude_id' => $post->id,
    'limit' => 4,
    'status' => 'published'
));

// Get comments
$comments_handler = new Hybrid_News_Live_Comments();
$comments = $comments_handler->get_comments($post->id);
?>

<div class="hybrid-news-single">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <article class="news-article">
                    <!-- Breaking news banner -->
                    <?php if ($post->is_breaking): ?>
                        <div class="breaking-banner">
                            <span class="breaking-label"><?php _e('BREAKING NEWS', 'hybrid-news-live'); ?></span>
                        </div>
                    <?php endif; ?>

                    <!-- Article header -->
                    <header class="article-header">
                        <div class="article-meta">
                            <span class="article-category" style="color: <?php echo esc_attr($post->category_color ?? '#000'); ?>">
                                <a href="<?php echo home_url('/category/' . ($post->category_slug ?? '')); ?>">
                                    <?php echo esc_html($post->category_name ?? 'Uncategorized'); ?>
                                </a>
                            </span>
                            <span class="article-date">
                                <i class="fas fa-clock"></i>
                                <?php echo date('F j, Y \a\t g:i A', strtotime($post->publish_time ?? 'now')); ?>
                            </span>
                            <span class="article-views">
                                <i class="fas fa-eye"></i>
                                <?php echo number_format($post->view_count ?? 0); ?> <?php _e('views', 'hybrid-news-live'); ?>
                            </span>
                        </div>

                        <h1 class="article-title"><?php echo esc_html($post->title ?? ''); ?></h1>

                        <?php if ($post->excerpt): ?>
                            <div class="article-excerpt">
                                <?php echo esc_html($post->excerpt); ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($post->author_name): ?>
                            <div class="article-author">
                                <span class="author-label"><?php _e('By', 'hybrid-news-live'); ?></span>
                                <span class="author-name"><?php echo esc_html($post->author_name); ?></span>
                            </div>
                        <?php endif; ?>
                    </header>

                    <!-- Featured image -->
                    <?php if ($post->featured_image): ?>
                        <div class="article-featured-image">
                            <img src="<?php echo esc_url($post->featured_image); ?>" 
                                 alt="<?php echo esc_attr($post->title ?? ''); ?>"
                                 class="img-fluid">
                            <?php if ($post->image_caption): ?>
                                <div class="image-caption">
                                    <?php echo esc_html($post->image_caption); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Article content -->
                    <div class="article-content">
                        <?php echo wp_kses_post($post->content ?? ''); ?>
                    </div>

                    <!-- Tags -->
                    <?php if ($post->tags): ?>
                        <div class="article-tags">
                            <h5><?php _e('Tags:', 'hybrid-news-live'); ?></h5>
                            <?php 
                            $tags = explode(',', $post->tags);
                            foreach ($tags as $tag): 
                                $tag = trim($tag);
                                if ($tag):
                            ?>
                                <span class="tag-item">
                                    <a href="<?php echo home_url('/tag/' . sanitize_title($tag)); ?>">
                                        #<?php echo esc_html($tag); ?>
                                    </a>
                                </span>
                            <?php 
                                endif;
                            endforeach; 
                            ?>
                        </div>
                    <?php endif; ?>

                    <!-- Social sharing -->
                    <div class="article-sharing">
                        <h5><?php _e('Share this article:', 'hybrid-news-live'); ?></h5>
                        <div class="social-share-buttons">
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(get_permalink()); ?>" 
                               class="share-btn facebook" target="_blank">
                                <i class="fab fa-facebook-f"></i> Facebook
                            </a>
                            <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(get_permalink()); ?>&text=<?php echo urlencode($post->title ?? ''); ?>" 
                               class="share-btn twitter" target="_blank">
                                <i class="fab fa-twitter"></i> Twitter
                            </a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode(get_permalink()); ?>" 
                               class="share-btn linkedin" target="_blank">
                                <i class="fab fa-linkedin-in"></i> LinkedIn
                            </a>
                            <a href="mailto:?subject=<?php echo urlencode($post->title ?? ''); ?>&body=<?php echo urlencode(get_permalink()); ?>" 
                               class="share-btn email">
                                <i class="fas fa-envelope"></i> Email
                            </a>
                        </div>
                    </div>

                    <!-- Comments section -->
                    <div class="article-comments">
                        <h3><?php _e('Comments', 'hybrid-news-live'); ?> (<?php echo count($comments); ?>)</h3>
                        
                        <!-- Comment form -->
                        <div class="comment-form-section">
                            <h4><?php _e('Leave a Comment', 'hybrid-news-live'); ?></h4>
                            <form class="comment-form" id="news-comment-form" data-post-id="<?php echo esc_attr($post->id); ?>">
                                <div class="form-row">
                                    <div class="col-md-6">
                                        <input type="text" name="author_name" placeholder="<?php _e('Your Name', 'hybrid-news-live'); ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="email" name="author_email" placeholder="<?php _e('Your Email', 'hybrid-news-live'); ?>" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <textarea name="content" rows="4" placeholder="<?php _e('Your Comment', 'hybrid-news-live'); ?>" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">
                                    <?php _e('Post Comment', 'hybrid-news-live'); ?>
                                </button>
                                <div class="form-message" id="comment-form-message"></div>
                            </form>
                        </div>

                        <!-- Comments list -->
                        <div class="comments-list" id="comments-list">
                            <?php foreach ($comments as $comment): ?>
                                <div class="comment-item" data-comment-id="<?php echo esc_attr($comment->id); ?>">
                                    <div class="comment-author">
                                        <strong><?php echo esc_html($comment->author_name ?? 'Anonymous'); ?></strong>
                                        <span class="comment-date">
                                            <?php echo date('M j, Y \a\t g:i A', strtotime($comment->created_at ?? 'now')); ?>
                                        </span>
                                    </div>
                                    <div class="comment-content">
                                        <?php echo esc_html($comment->content ?? ''); ?>
                                    </div>
                                    <div class="comment-actions">
                                        <button type="button" class="btn-like" data-comment-id="<?php echo esc_attr($comment->id); ?>">
                                            <i class="fas fa-thumbs-up"></i>
                                            <span class="like-count"><?php echo number_format($comment->like_count ?? 0); ?></span>
                                        </button>
                                        <button type="button" class="btn-reply" data-comment-id="<?php echo esc_attr($comment->id); ?>">
                                            <i class="fas fa-reply"></i> <?php _e('Reply', 'hybrid-news-live'); ?>
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </article>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <aside class="news-sidebar">
                    <!-- Related posts -->
                    <?php if ($related_posts): ?>
                        <div class="sidebar-widget related-posts">
                            <h4><?php _e('Related Articles', 'hybrid-news-live'); ?></h4>
                            <?php foreach ($related_posts as $related): ?>
                                <div class="related-post-item">
                                    <?php if ($related->featured_image): ?>
                                        <div class="related-image">
                                            <a href="<?php echo home_url('/news/' . $related->slug); ?>">
                                                <img src="<?php echo esc_url($related->featured_image); ?>" 
                                                     alt="<?php echo esc_attr($related->title); ?>">
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                    <div class="related-content">
                                        <h5>
                                            <a href="<?php echo home_url('/news/' . $related->slug); ?>">
                                                <?php echo esc_html($related->title); ?>
                                            </a>
                                        </h5>
                                        <span class="related-date">
                                            <?php echo date('M j, Y', strtotime($related->publish_time)); ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Newsletter signup -->
                    <div class="sidebar-widget newsletter-widget">
                        <?php echo do_shortcode('[hybrid_newsletter_signup style="sidebar"]'); ?>
                    </div>

                    <!-- Weather widget -->
                    <div class="sidebar-widget weather-widget">
                        <?php echo do_shortcode('[hybrid_weather_widget layout="sidebar"]'); ?>
                    </div>

                    <!-- Popular posts -->
                    <div class="sidebar-widget popular-posts">
                        <?php echo do_shortcode('[hybrid_trending_news count="5" layout="sidebar" timeframe="week"]'); ?>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</div>

<style>
.hybrid-news-single {
    padding: 20px 0;
}

.breaking-banner {
    background: linear-gradient(45deg, #d32f2f, #f44336);
    color: white;
    padding: 10px 20px;
    margin-bottom: 20px;
    border-radius: 5px;
    text-align: center;
    font-weight: bold;
    animation: pulse 2s infinite;
}

.article-header {
    margin-bottom: 30px;
    border-bottom: 2px solid #eee;
    padding-bottom: 20px;
}

.article-meta {
    margin-bottom: 15px;
    font-size: 0.9em;
    color: #666;
}

.article-meta span {
    margin-right: 20px;
}

.article-meta i {
    margin-right: 5px;
}

.article-title {
    font-size: 2.5em;
    font-weight: 700;
    line-height: 1.2;
    margin-bottom: 15px;
    color: #333;
}

.article-excerpt {
    font-size: 1.2em;
    color: #666;
    font-style: italic;
    margin-bottom: 15px;
    padding: 15px;
    background: #f8f9fa;
    border-left: 4px solid #007cba;
}

.article-author {
    font-size: 0.95em;
    color: #555;
}

.article-featured-image {
    margin: 30px 0;
    text-align: center;
}

.image-caption {
    font-size: 0.9em;
    color: #666;
    font-style: italic;
    margin-top: 10px;
    text-align: center;
}

.article-content {
    font-size: 1.1em;
    line-height: 1.7;
    margin-bottom: 30px;
}

.article-content p {
    margin-bottom: 20px;
}

.article-tags {
    margin: 30px 0;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 8px;
}

.tag-item {
    display: inline-block;
    margin: 5px 10px 5px 0;
}

.tag-item a {
    background: #007cba;
    color: white;
    padding: 5px 12px;
    border-radius: 20px;
    text-decoration: none;
    font-size: 0.9em;
    transition: background 0.3s;
}

.tag-item a:hover {
    background: #005a87;
}

.article-sharing {
    margin: 30px 0;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 8px;
}

.social-share-buttons {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.share-btn {
    padding: 10px 15px;
    border-radius: 5px;
    text-decoration: none;
    color: white;
    font-size: 0.9em;
    transition: opacity 0.3s;
}

.share-btn:hover {
    opacity: 0.8;
    text-decoration: none;
    color: white;
}

.share-btn.facebook { background: #3b5998; }
.share-btn.twitter { background: #1da1f2; }
.share-btn.linkedin { background: #0077b5; }
.share-btn.email { background: #34495e; }

.article-comments {
    margin-top: 40px;
}

.comment-form-section {
    margin-bottom: 30px;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 8px;
}

.comment-item {
    padding: 20px;
    border: 1px solid #eee;
    border-radius: 8px;
    margin-bottom: 15px;
    background: white;
}

.comment-author {
    margin-bottom: 10px;
    font-size: 0.9em;
}

.comment-date {
    color: #666;
    margin-left: 10px;
}

.comment-content {
    margin-bottom: 15px;
    line-height: 1.6;
}

.comment-actions {
    display: flex;
    gap: 15px;
    align-items: center;
}

.btn-like, .btn-reply {
    background: none;
    border: none;
    color: #666;
    font-size: 0.9em;
    cursor: pointer;
    transition: color 0.3s;
}

.btn-like:hover, .btn-reply:hover {
    color: #007cba;
}

.news-sidebar {
    padding-left: 30px;
}

.sidebar-widget {
    margin-bottom: 30px;
    padding: 20px;
    background: white;
    border: 1px solid #eee;
    border-radius: 8px;
}

.sidebar-widget h4 {
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #007cba;
    color: #333;
}

.related-post-item {
    display: flex;
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid #eee;
}

.related-image {
    width: 80px;
    height: 60px;
    margin-right: 15px;
    overflow: hidden;
    border-radius: 4px;
}

.related-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.related-content h5 {
    font-size: 0.95em;
    line-height: 1.3;
    margin-bottom: 5px;
}

.related-content h5 a {
    color: #333;
    text-decoration: none;
    transition: color 0.3s;
}

.related-content h5 a:hover {
    color: #007cba;
}

.related-date {
    font-size: 0.8em;
    color: #666;
}

@media (max-width: 768px) {
    .article-title {
        font-size: 1.8em;
    }
    
    .social-share-buttons {
        flex-direction: column;
    }
    
    .news-sidebar {
        padding-left: 0;
        margin-top: 30px;
    }
    
    .related-post-item {
        flex-direction: column;
    }
    
    .related-image {
        width: 100%;
        height: 150px;
        margin-right: 0;
        margin-bottom: 10px;
    }
}
</style>

<script>
jQuery(document).ready(function($) {
    // Comment form submission
    $('#news-comment-form').on('submit', function(e) {
        e.preventDefault();
        
        var form = $(this);
        var formData = form.serialize();
        
        $.ajax({
            url: hybrid_news_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'submit_news_comment',
                nonce: hybrid_news_ajax.nonce,
                ...Object.fromEntries(new URLSearchParams(formData))
            },
            beforeSend: function() {
                form.find('button[type="submit"]').prop('disabled', true).text('<?php _e("Posting...", "hybrid-news-live"); ?>');
            },
            success: function(response) {
                if (response.success) {
                    $('#comment-form-message').html('<div class="alert alert-success">' + response.data.message + '</div>');
                    form[0].reset();
                    location.reload(); // Reload to show new comment
                } else {
                    $('#comment-form-message').html('<div class="alert alert-danger">' + response.data.message + '</div>');
                }
            },
            error: function() {
                $('#comment-form-message').html('<div class="alert alert-danger"><?php _e("Error submitting comment. Please try again.", "hybrid-news-live"); ?></div>');
            },
            complete: function() {
                form.find('button[type="submit"]').prop('disabled', false).text('<?php _e("Post Comment", "hybrid-news-live"); ?>');
            }
        });
    });
    
    // Like comment
    $('.btn-like').on('click', function() {
        var btn = $(this);
        var commentId = btn.data('comment-id');
        
        $.ajax({
            url: hybrid_news_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'like_comment',
                nonce: hybrid_news_ajax.nonce,
                comment_id: commentId
            },
            success: function(response) {
                if (response.success) {
                    btn.find('.like-count').text(response.data.like_count);
                    btn.addClass('liked');
                }
            }
        });
    });
});
</script>

<?php get_footer(); ?>
