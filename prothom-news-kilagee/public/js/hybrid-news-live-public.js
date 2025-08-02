/**
 * Public-facing JavaScript for Hybrid News Live plugin
 *
 * @package HybridNewsLive
 * @version 1.0.0
 */

(function($) {
    'use strict';

    // Main plugin object
    const HybridNewsLive = {
        init: function() {
            this.initBreakingTicker();
            this.initLiveStream();
            this.initNewsletterSignup();
            this.initUserSubmission();
            this.initNewsSearch();
            this.initLiveUpdates();
            this.initWeatherWidget();
            this.initSocialFeeds();
            this.initPollWidget();
            this.initNewsStats();
            this.initLoadMore();
            this.initLikeButtons();
            this.initComments();
            this.initCalendar();
            this.initTrending();
            this.initViewTracking();
            this.bindEvents();
        },

        // Breaking news ticker
        initBreakingTicker: function() {
            const $ticker = $('.hybrid-breaking-ticker');
            if ($ticker.length === 0) return;

            this.loadBreakingNews($ticker);
            
            // Auto-refresh every 5 minutes
            setInterval(() => {
                this.loadBreakingNews($ticker);
            }, 300000);
        },

        loadBreakingNews: function($ticker) {
            $.ajax({
                url: hybrid_news_live_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'hybrid_get_breaking_news',
                    nonce: hybrid_news_live_ajax.nonce
                },
                success: function(response) {
                    if (response.success && response.data.length > 0) {
                        let html = '';
                        response.data.forEach(function(item) {
                            html += `<span class="ticker-item">${item.title}</span>`;
                        });
                        $ticker.find('.ticker-items').html(html);
                    }
                }
            });
        },

        // Live stream functionality
        initLiveStream: function() {
            const $streams = $('.hybrid-live-stream');
            if ($streams.length === 0) return;

            $streams.each(function() {
                const $stream = $(this);
                const streamId = $stream.data('stream-id');
                
                // Initialize chat
                HybridNewsLive.initStreamChat($stream, streamId);
                
                // Load live updates
                HybridNewsLive.loadLiveUpdates($stream, streamId);
                
                // Update viewer count every 30 seconds
                setInterval(() => {
                    HybridNewsLive.updateViewerCount($stream, streamId);
                }, 30000);
            });
        },

        initStreamChat: function($stream, streamId) {
            const $chatInput = $stream.find('.chat-input input');
            const $sendButton = $stream.find('.send-message');
            
            $sendButton.on('click', function() {
                const message = $chatInput.val().trim();
                if (message) {
                    HybridNewsLive.sendChatMessage(streamId, message, $stream);
                    $chatInput.val('');
                }
            });
            
            $chatInput.on('keypress', function(e) {
                if (e.which === 13) { // Enter key
                    $sendButton.click();
                }
            });
            
            // Load existing messages
            this.loadChatMessages($stream, streamId);
        },

        sendChatMessage: function(streamId, message, $stream) {
            $.ajax({
                url: hybrid_news_live_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'hybrid_send_chat_message',
                    stream_id: streamId,
                    message: message,
                    nonce: hybrid_news_live_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        HybridNewsLive.loadChatMessages($stream, streamId);
                    }
                }
            });
        },

        loadChatMessages: function($stream, streamId) {
            const $chatMessages = $stream.find('.chat-messages');
            
            $.ajax({
                url: hybrid_news_live_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'hybrid_load_chat_messages',
                    stream_id: streamId,
                    nonce: hybrid_news_live_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        $chatMessages.html(response.data.html);
                        $chatMessages.scrollTop($chatMessages[0].scrollHeight);
                    }
                }
            });
        },

        // Newsletter signup
        initNewsletterSignup: function() {
            const $forms = $('.newsletter-form');
            
            $forms.on('submit', function(e) {
                e.preventDefault();
                
                const $form = $(this);
                const $message = $form.find('.form-message');
                const formData = $form.serialize();
                
                $form.find('button').prop('disabled', true).text(hybrid_news_live_ajax.strings.loading);
                
                $.ajax({
                    url: hybrid_news_live_ajax.ajax_url,
                    type: 'POST',
                    data: formData + '&action=hybrid_newsletter_signup&nonce=' + hybrid_news_live_ajax.nonce,
                    success: function(response) {
                        if (response.success) {
                            $message.removeClass('error').addClass('success').text(response.data.message);
                            $form[0].reset();
                        } else {
                            $message.removeClass('success').addClass('error').text(response.data.message);
                        }
                    },
                    error: function() {
                        $message.removeClass('success').addClass('error').text(hybrid_news_live_ajax.strings.error);
                    },
                    complete: function() {
                        $form.find('button').prop('disabled', false).text(hybrid_news_live_ajax.strings.subscribe);
                    }
                });
            });
        },

        // User submission form
        initUserSubmission: function() {
            const $forms = $('.submission-form');
            
            $forms.on('submit', function(e) {
                e.preventDefault();
                
                const $form = $(this);
                const $message = $form.find('.form-message');
                const formData = new FormData(this);
                formData.append('action', 'hybrid_user_submission');
                formData.append('nonce', hybrid_news_live_ajax.nonce);
                
                $form.find('button').prop('disabled', true).text(hybrid_news_live_ajax.strings.loading);
                
                $.ajax({
                    url: hybrid_news_live_ajax.ajax_url,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success) {
                            $message.removeClass('error').addClass('success').text(response.data.message);
                            $form[0].reset();
                        } else {
                            $message.removeClass('success').addClass('error').text(response.data.message);
                        }
                    },
                    error: function() {
                        $message.removeClass('success').addClass('error').text(hybrid_news_live_ajax.strings.error);
                    },
                    complete: function() {
                        $form.find('button').prop('disabled', false).text(hybrid_news_live_ajax.strings.submit_news);
                    }
                });
            });
        },

        // News search
        initNewsSearch: function() {
            const $searchForms = $('.search-form');
            const $searchInputs = $('.search-input');
            let searchTimeout;
            
            $searchForms.on('submit', function(e) {
                e.preventDefault();
                HybridNewsLive.performSearch($(this));
            });
            
            // Live search
            $searchInputs.on('input', function() {
                const $input = $(this);
                const $form = $input.closest('.search-form');
                
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    if ($input.val().length >= 3) {
                        HybridNewsLive.performSearch($form);
                    } else {
                        $form.find('.search-results').empty();
                    }
                }, 300);
            });
        },

        performSearch: function($form) {
            const $results = $form.find('.search-results');
            const formData = $form.serialize();
            
            $results.html('<div class="hybrid-loading">Searching...</div>');
            
            $.ajax({
                url: hybrid_news_live_ajax.ajax_url,
                type: 'POST',
                data: formData + '&action=hybrid_search_news&nonce=' + hybrid_news_live_ajax.nonce,
                success: function(response) {
                    if (response.success) {
                        $results.html(response.data.html);
                    } else {
                        $results.html('<p class="hybrid-error">' + response.data.message + '</p>');
                    }
                },
                error: function() {
                    $results.html('<p class="hybrid-error">' + hybrid_news_live_ajax.strings.error + '</p>');
                }
            });
        },

        // Live updates
        initLiveUpdates: function() {
            const $liveUpdates = $('.hybrid-live-updates');
            
            $liveUpdates.each(function() {
                const $widget = $(this);
                const eventId = $widget.data('event-id');
                const refreshInterval = parseInt($widget.data('refresh')) * 1000;
                
                // Load initial updates
                HybridNewsLive.loadLiveUpdates($widget, eventId);
                
                // Auto-refresh
                setInterval(() => {
                    HybridNewsLive.loadLiveUpdates($widget, eventId);
                }, refreshInterval);
            });
        },

        loadLiveUpdates: function($widget, eventId) {
            const $content = $widget.find('.live-updates-content');
            
            $.ajax({
                url: hybrid_news_live_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'hybrid_get_live_updates',
                    stream_id: eventId,
                    last_update: $widget.data('last-update') || '',
                    nonce: hybrid_news_live_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        $content.html(response.data.html);
                        $widget.find('.update-time').text(new Date().toLocaleTimeString());
                    }
                }
            });
        },

        // Weather widget
        initWeatherWidget: function() {
            const $widgets = $('.hybrid-weather-widget');
            
            $widgets.each(function() {
                const $widget = $(this);
                const location = $widget.data('location');
                const units = $widget.data('units');
                
                HybridNewsLive.loadWeatherData($widget, location, units);
            });
        },

        loadWeatherData: function($widget, location, units) {
            $.ajax({
                url: hybrid_news_live_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'hybrid_load_weather',
                    location: location,
                    units: units,
                    nonce: hybrid_news_live_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        const data = response.data;
                        $widget.find('.weather-temp').text(data.temperature + '°');
                        $widget.find('.weather-condition').text(data.condition);
                        
                        if (data.forecast) {
                            let forecastHtml = '';
                            data.forecast.forEach(function(day) {
                                forecastHtml += `
                                    <div class="forecast-day">
                                        <div>${day.day}</div>
                                        <div class="forecast-temp">${day.temp}°</div>
                                    </div>
                                `;
                            });
                            $widget.find('.weather-forecast').html(forecastHtml);
                        }
                    }
                }
            });
        },

        // Social feeds
        initSocialFeeds: function() {
            const $feeds = $('.hybrid-social-feeds');
            
            $feeds.each(function() {
                const $feed = $(this);
                const platforms = $feed.data('platforms').split(',');
                const count = $feed.data('count');
                
                platforms.forEach(function(platform) {
                    HybridNewsLive.loadSocialFeed($feed, platform.trim(), count);
                });
            });
        },

        loadSocialFeed: function($feed, platform, count) {
            const $platform = $feed.find(`.social-platform[data-platform="${platform}"]`);
            const $posts = $platform.find('.platform-posts');
            
            $.ajax({
                url: hybrid_news_live_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'hybrid_load_social_feed',
                    platform: platform,
                    count: count,
                    nonce: hybrid_news_live_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        $posts.html(response.data.html);
                    } else {
                        $posts.html('<p class="hybrid-error">Failed to load posts</p>');
                    }
                }
            });
        },

        // Poll widget
        initPollWidget: function() {
            const $polls = $('.hybrid-poll-widget');
            
            $polls.each(function() {
                const $poll = $(this);
                const pollId = $poll.data('poll-id');
                
                HybridNewsLive.loadPoll($poll, pollId);
            });
            
            // Handle poll voting
            $(document).on('submit', '.poll-form', function(e) {
                e.preventDefault();
                
                const $form = $(this);
                const $poll = $form.closest('.hybrid-poll-widget');
                const pollId = $poll.data('poll-id');
                const optionId = $form.find('input[name="poll_option"]:checked').val();
                
                if (!optionId) {
                    alert('Please select an option');
                    return;
                }
                
                HybridNewsLive.submitPollVote($poll, pollId, optionId);
            });
        },

        loadPoll: function($poll, pollId) {
            const $content = $poll.find('.poll-content');
            
            $.ajax({
                url: hybrid_news_live_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'hybrid_load_poll',
                    poll_id: pollId,
                    nonce: hybrid_news_live_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        $content.html(response.data.html);
                    }
                }
            });
        },

        submitPollVote: function($poll, pollId, optionId) {
            $.ajax({
                url: hybrid_news_live_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'hybrid_submit_poll_vote',
                    poll_id: pollId,
                    option_id: optionId,
                    nonce: hybrid_news_live_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        HybridNewsLive.loadPoll($poll, pollId);
                    } else {
                        alert(response.data.message);
                    }
                }
            });
        },

        // News statistics
        initNewsStats: function() {
            const $stats = $('.hybrid-news-stats');
            
            $stats.each(function() {
                const $widget = $(this);
                const period = $widget.data('period');
                
                HybridNewsLive.loadNewsStats($widget, period);
            });
            
            // Handle period changes
            $(document).on('change', '.stats-period-filter', function() {
                const $select = $(this);
                const $widget = $select.closest('.hybrid-news-stats');
                const period = $select.val();
                
                HybridNewsLive.loadNewsStats($widget, period);
            });
        },

        loadNewsStats: function($widget, period) {
            $.ajax({
                url: hybrid_news_live_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'hybrid_load_news_stats',
                    period: period,
                    nonce: hybrid_news_live_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        const data = response.data;
                        
                        // Update metrics
                        $widget.find('.stat-item').each(function() {
                            const $item = $(this);
                            const metric = $item.data('metric');
                            if (data.metrics[metric]) {
                                $item.find('.stat-value').text(data.metrics[metric]);
                            }
                        });
                        
                        // Update chart if enabled
                        if (data.chart_data && $widget.find('.stats-chart').length > 0) {
                            HybridNewsLive.updateStatsChart($widget, data.chart_data);
                        }
                    }
                }
            });
        },

        updateStatsChart: function($widget, chartData) {
            const $canvas = $widget.find('.stats-chart');
            const ctx = $canvas[0].getContext('2d');
            
            // Destroy existing chart if it exists
            if ($canvas.data('chart')) {
                $canvas.data('chart').destroy();
            }
            
            const chart = new Chart(ctx, {
                type: 'line',
                data: chartData,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
            
            $canvas.data('chart', chart);
        },

        // Load more functionality
        initLoadMore: function() {
            $(document).on('click', '.load-more-btn', function(e) {
                e.preventDefault();
                
                const $btn = $(this);
                const $container = $btn.closest('.news-container');
                const page = parseInt($btn.data('page')) + 1;
                const category = $btn.data('category');
                
                $btn.text(hybrid_news_live_ajax.strings.loading).prop('disabled', true);
                
                $.ajax({
                    url: hybrid_news_live_ajax.ajax_url,
                    type: 'POST',
                    data: {
                        action: 'hybrid_load_more_news',
                        page: page,
                        per_page: 10,
                        category: category,
                        nonce: hybrid_news_live_ajax.nonce
                    },
                    success: function(response) {
                        if (response.success) {
                            $container.find('.news-list').append(response.data.html);
                            
                            if (response.data.has_more) {
                                $btn.data('page', page).text('Load More').prop('disabled', false);
                            } else {
                                $btn.remove();
                            }
                        } else {
                            $btn.text('Load More').prop('disabled', false);
                        }
                    }
                });
            });
        },

        // Like buttons
        initLikeButtons: function() {
            $(document).on('click', '.like-btn', function(e) {
                e.preventDefault();
                
                const $btn = $(this);
                const postId = $btn.data('post-id');
                
                if ($btn.hasClass('liked')) {
                    return; // Already liked
                }
                
                $.ajax({
                    url: hybrid_news_live_ajax.ajax_url,
                    type: 'POST',
                    data: {
                        action: 'hybrid_like_post',
                        post_id: postId,
                        nonce: hybrid_news_live_ajax.nonce
                    },
                    success: function(response) {
                        if (response.success) {
                            $btn.addClass('liked');
                            $btn.find('.like-count').text(response.data.like_count);
                        }
                    }
                });
            });
        },

        // Comments
        initComments: function() {
            $(document).on('submit', '.comment-form', function(e) {
                e.preventDefault();
                
                const $form = $(this);
                const $message = $form.find('.form-message');
                const formData = $form.serialize();
                
                $form.find('button').prop('disabled', true).text(hybrid_news_live_ajax.strings.loading);
                
                $.ajax({
                    url: hybrid_news_live_ajax.ajax_url,
                    type: 'POST',
                    data: formData + '&action=hybrid_submit_comment&nonce=' + hybrid_news_live_ajax.nonce,
                    success: function(response) {
                        if (response.success) {
                            $message.removeClass('error').addClass('success').text(response.data.message);
                            $form[0].reset();
                            
                            // Reload comments
                            const postId = $form.find('input[name="post_id"]').val();
                            HybridNewsLive.loadComments(postId);
                        } else {
                            $message.removeClass('success').addClass('error').text(response.data.message);
                        }
                    },
                    complete: function() {
                        $form.find('button').prop('disabled', false).text('Submit Comment');
                    }
                });
            });
        },

        loadComments: function(postId) {
            const $commentsContainer = $(`.comments-container[data-post-id="${postId}"]`);
            
            $.ajax({
                url: hybrid_news_live_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'hybrid_load_comments',
                    post_id: postId,
                    nonce: hybrid_news_live_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        $commentsContainer.html(response.data.html);
                    }
                }
            });
        },

        // Track post views
        trackView: function(postId) {
            if (!postId) return;
            
            $.ajax({
                url: hybrid_news_live_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'hybrid_track_view',
                    post_id: postId,
                    nonce: hybrid_news_live_ajax.nonce
                }
            });
        },

        // Update viewer count for live streams
        updateViewerCount: function($stream, streamId) {
            $.ajax({
                url: hybrid_news_live_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'hybrid_increment_stream_viewer',
                    stream_id: streamId,
                    nonce: hybrid_news_live_ajax.nonce
                },
                success: function(response) {
                    if (response.success && response.data.viewer_count) {
                        $stream.find('.viewer-count').text(response.data.viewer_count);
                    }
                }
            });
        },

        // Load trending topics
        loadTrending: function($container) {
            $.ajax({
                url: hybrid_news_live_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'hybrid_get_trending',
                    nonce: hybrid_news_live_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        $container.html(response.data);
                    }
                }
            });
        },

        // Initialize trending widgets
        initTrending: function() {
            const $trending = $('.hybrid-trending-widget');
            
            $trending.each(function() {
                const $widget = $(this);
                HybridNewsLive.loadTrending($widget);
                
                // Auto-refresh every 10 minutes
                setInterval(() => {
                    HybridNewsLive.loadTrending($widget);
                }, 600000);
            });
        },

        // Auto-track views on single posts
        initViewTracking: function() {
            const postId = $('article[data-post-id]').data('post-id') || 
                          $('.single-news[data-post-id]').data('post-id') ||
                          $('body').data('post-id');
            
            if (postId) {
                // Track view after 5 seconds to ensure real engagement
                setTimeout(() => {
                    this.trackView(postId);
                }, 5000);
            }
        },

        // Calendar with categories
        loadCalendarData: function($calendar, month, year) {
            month = month || new Date().getMonth() + 1;
            year = year || new Date().getFullYear();
            
            $.ajax({
                url: hybrid_news_live_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'hybrid_get_categories',
                    nonce: hybrid_news_live_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        // Load categories first, then calendar
                        $calendar.find('.calendar-categories').html(response.data);
                        HybridNewsLive.loadCalendarGrid($calendar, month, year);
                    }
                }
            });
        },

        loadCalendarGrid: function($calendar, month, year) {
            $.ajax({
                url: hybrid_news_live_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'hybrid_get_news_by_date',
                    month: month,
                    year: year,
                    nonce: hybrid_news_live_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        $calendar.find('.calendar-grid').html(response.data);
                        $calendar.data('month', month).data('year', year);
                    }
                }
            });
        },

        loadCalendarPosts: function($calendar, year, month, day) {
            const $postsContainer = $calendar.find('.calendar-posts');
            const dateStr = `${year}-${month.toString().padStart(2, '0')}-${day.toString().padStart(2, '0')}`;
            
            $.ajax({
                url: hybrid_news_live_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'hybrid_get_news_by_date',
                    date: dateStr,
                    exclude_breaking: false,
                    nonce: hybrid_news_live_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        $postsContainer.html(response.data);
                    }
                }
            });
        },

        // Calendar initialization
        initCalendar: function() {
            const $calendars = $('.hybrid-news-calendar');
            
            $calendars.each(function() {
                const $calendar = $(this);
                HybridNewsLive.loadCalendarData($calendar);
            });
            
            // Handle calendar navigation
            $(document).on('click', '.calendar-nav', function(e) {
                e.preventDefault();
                
                const $btn = $(this);
                const $calendar = $btn.closest('.hybrid-news-calendar');
                const month = $btn.data('month');
                const year = $btn.data('year');
                
                HybridNewsLive.loadCalendarData($calendar, month, year);
            });
            
            // Handle date clicks
            $(document).on('click', '.calendar-date', function(e) {
                e.preventDefault();
                
                const $date = $(this);
                const $calendar = $date.closest('.hybrid-news-calendar');
                const day = $date.data('day');
                const month = $calendar.data('month');
                const year = $calendar.data('year');
                
                HybridNewsLive.loadCalendarPosts($calendar, year, month, day);
            });
        },

        // Bind general events
        bindEvents: function() {
            // Smooth scrolling for anchor links
            $('a[href^="#"]').on('click', function(e) {
                const target = $(this.getAttribute('href'));
                if (target.length) {
                    e.preventDefault();
                    $('html, body').stop().animate({
                        scrollTop: target.offset().top - 100
                    }, 1000);
                }
            });
            
            // Auto-hide notifications
            setTimeout(function() {
                $('.hybrid-notice').fadeOut();
            }, 5000);
            
            // Handle responsive images
            $('img').on('load', function() {
                $(this).addClass('loaded');
            });
            
            // Initialize tooltips if Bootstrap is available
            if (typeof bootstrap !== 'undefined') {
                $('[data-bs-toggle="tooltip"]').tooltip();
            }
        }
    };

    // Initialize when document is ready
    $(document).ready(function() {
        HybridNewsLive.init();
    });

    // Expose to global scope for external access
    window.HybridNewsLive = HybridNewsLive;

})(jQuery);
