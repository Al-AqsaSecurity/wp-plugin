<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hybrid News Live - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/b                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 mb-0">Dashboard</h1>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-primary" id="refresh-data">
                            <i class="fas fa-sync-alt"></i> Refresh
                        </button>
                        <button class="btn btn-primary" id="add-breaking-news">
                            <i class="fas fa-plus"></i> Add Breaking News
                        </button>
                    </div>
                </div>
                
                <!-- Notifications -->
                <?php if (isset($_GET['sample_data']) && $_GET['sample_data'] === 'inserted'): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i>
                        <strong>Success!</strong> Sample data has been inserted successfully. Your breaking news ticker should now work properly.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if ($stats['breaking_news'] == 0): ?>
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>No Breaking News Found!</strong> 
                        Your breaking news ticker might be empty. 
                        <a href="<?php echo admin_url('admin.php?page=hybrid-news-live&hybrid_debug=breaking_news'); ?>" target="_blank" class="alert-link">Debug Breaking News</a> or 
                        <a href="<?php echo admin_url('admin.php?page=hybrid-news-live&hybrid_force_sample_data=1'); ?>" class="alert-link">Insert Sample Data</a>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .dashboard-stats {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
            border: 1px solid rgba(255,255,255,0.2);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            font-size: 0.9rem;
            opacity: 0.8;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .recent-activity {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .activity-header {
            background: #f8f9fa;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #dee2e6;
        }
        
        .activity-item {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #f1f3f4;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }
        
        .activity-icon.news { background: #e3f2fd; color: #1976d2; }
        .activity-icon.stream { background: #fff3e0; color: #f57c00; }
        .activity-icon.user { background: #f3e5f5; color: #7b1fa2; }
        .activity-icon.comment { background: #e8f5e8; color: #388e3c; }
        
        .activity-content {
            flex: 1;
        }
        
        .activity-title {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        
        .activity-meta {
            font-size: 0.875rem;
            color: #6c757d;
        }
        
        .quick-actions {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            padding: 1.5rem;
        }
        
        .quick-action-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 1rem;
            border-radius: 10px;
            text-decoration: none;
            display: block;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 1rem;
        }
        
        .quick-action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102,126,234,0.3);
            color: white;
            text-decoration: none;
        }
        
        .chart-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            padding: 1.5rem;
        }
        
        .breaking-news-alert {
            background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%);
            color: white;
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1rem;
        }
        
        .live-indicator {
            display: inline-block;
            width: 8px;
            height: 8px;
            background: #ff0000;
            border-radius: 50%;
            animation: pulse 1s infinite;
            margin-right: 0.5rem;
        }
        
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
        }
        
        .news-table {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .table-header {
            background: #f8f9fa;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            justify-content: between;
            align-items: center;
        }
        
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status-published { background: #d4edda; color: #155724; }
        .status-draft { background: #fff3cd; color: #856404; }
        .status-pending { background: #cce7ff; color: #004085; }
        .status-breaking { background: #f8d7da; color: #721c24; }
        
        /* Calendar Widget Styles */
        .calendar-widget {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            padding: 1.5rem;
            margin-top: 20px;
        }
        
        .calendar-header {
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        
        .date-display {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            min-width: 250px;
            text-align: center;
        }
        
        .date-display:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102,126,234,0.3);
        }
        
        .english-date {
            display: block;
            font-weight: 600;
            margin-bottom: 4px;
        }
        
        .bangla-date {
            display: block;
            font-size: 0.9em;
            opacity: 0.9;
        }
        
        .calendar-modal {
            position: absolute;
            top: 100%;
            left: 0;
            z-index: 1000;
            background: white;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            padding: 20px;
            min-width: 320px;
        }
        
        .calendar-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .month-year {
            font-weight: 600;
            font-size: 1.1em;
        }
        
        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 5px;
            margin-bottom: 15px;
        }
        
        .calendar-day-header {
            text-align: center;
            font-weight: 600;
            padding: 8px;
            background: #f8f9fa;
            border-radius: 4px;
            font-size: 0.85em;
        }
        
        .calendar-day {
            text-align: center;
            padding: 10px;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
        }
        
        .calendar-day:hover {
            background: #e3f2fd;
        }
        
        .calendar-day.active {
            background: #667eea;
            color: white;
        }
        
        .calendar-day.other-month {
            color: #ccc;
        }
        
        .calendar-day.has-news::after {
            content: '';
            position: absolute;
            bottom: 2px;
            right: 2px;
            width: 6px;
            height: 6px;
            background: #ff4757;
            border-radius: 50%;
        }
        
        .calendar-footer {
            display: flex;
            justify-content: space-between;
            border-top: 1px solid #eee;
            padding-top: 15px;
        }
        
        .filtered-news-section {
            margin-top: 30px;
            border-top: 2px solid #eee;
            padding-top: 20px;
        }
        
        .news-results-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .news-count {
            background: #667eea;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85em;
        }
        
        .news-results-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .news-item-card {
            background: white;
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 15px;
            transition: all 0.3s ease;
        }
        
        .news-item-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .news-item-title {
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
            text-decoration: none;
        }
        
        .news-item-title:hover {
            color: #667eea;
        }
        
        .news-item-meta {
            font-size: 0.85em;
            color: #666;
            margin-bottom: 10px;
        }
        
        .news-item-excerpt {
            color: #777;
            line-height: 1.5;
        }
        
        .language-toggle .btn {
            font-family: 'SolaimanLipi', sans-serif;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 bg-dark text-white p-0">
                <div class="d-flex flex-column min-vh-100">
                    <div class="p-3 border-bottom border-secondary">
                        <h5 class="mb-0">
                            <i class="fas fa-newspaper"></i>
                            Hybrid News Live
                        </h5>
                    </div>
                    <nav class="flex-grow-1">
                        <ul class="nav nav-pills flex-column">
                            <li class="nav-item">
                                <a class="nav-link text-white active" href="#dashboard">
                                    <i class="fas fa-tachometer-alt"></i> Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white" href="#news">
                                    <i class="fas fa-newspaper"></i> News Posts
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white" href="#live">
                                    <i class="fas fa-video"></i> Live Streams
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white" href="#categories">
                                    <i class="fas fa-tags"></i> Categories
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white" href="#comments">
                                    <i class="fas fa-comments"></i> Comments
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white" href="#imports">
                                    <i class="fas fa-upload"></i> Import
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white" href="#newsletter">
                                    <i class="fas fa-envelope"></i> Newsletter
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white" href="#settings">
                                    <i class="fas fa-cog"></i> Settings
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-10 p-4">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 mb-0">Dashboard</h1>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-primary" id="refresh-data">
                            <i class="fas fa-sync-alt"></i> Refresh
                        </button>
                        <button class="btn btn-primary" id="add-breaking-news">
                            <i class="fas fa-plus"></i> Breaking News
                        </button>
                    </div>
                </div>
                
                <!-- Breaking News Alert -->
                <div class="breaking-news-alert" id="breaking-alert" style="display: none;">
                    <div class="d-flex align-items-center">
                        <span class="live-indicator"></span>
                        <strong>BREAKING:</strong>
                        <span class="ms-2" id="breaking-text"></span>
                        <button class="btn btn-sm btn-outline-light ms-auto" id="dismiss-breaking">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Statistics Cards -->
                <div class="dashboard-stats">
                    <div class="row g-4">
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-number" id="total-posts">0</div>
                                <div class="stat-label">Total Posts</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-number" id="total-views">0</div>
                                <div class="stat-label">Total Views</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-number" id="live-streams">0</div>
                                <div class="stat-label">Live Streams</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-number" id="newsletter-subs">0</div>
                                <div class="stat-label">Newsletter Subs</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row g-4">
                    <!-- Recent Activity -->
                    <div class="col-md-6">
                        <div class="recent-activity">
                            <div class="activity-header">
                                <h5 class="mb-0">Recent Activity</h5>
                            </div>
                            <div id="activity-list">
                                <!-- Activity items will be loaded via AJAX -->
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Actions -->
                    <div class="col-md-3">
                        <div class="quick-actions">
                            <h5 class="mb-3">Quick Actions</h5>
                            <a href="#" class="quick-action-btn" id="create-post">
                                <i class="fas fa-plus"></i><br>
                                <small>Create Post</small>
                            </a>
                            <a href="#" class="quick-action-btn" id="start-stream">
                                <i class="fas fa-video"></i><br>
                                <small>Start Stream</small>
                            </a>
                            <a href="#" class="quick-action-btn" id="send-newsletter">
                                <i class="fas fa-envelope"></i><br>
                                <small>Send Newsletter</small>
                            </a>
                            <a href="#" class="quick-action-btn" id="import-content">
                                <i class="fas fa-upload"></i><br>
                                <small>Import Content</small>
                            </a>
                            <a href="<?php echo admin_url('admin.php?page=hybrid-news-live&hybrid_debug=breaking_news'); ?>" class="quick-action-btn" target="_blank" style="background: #ff6b6b;">
                                <i class="fas fa-bug"></i><br>
                                <small>Debug Breaking News</small>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Analytics Chart -->
                    <div class="col-md-3">
                        <div class="chart-container">
                            <h5 class="mb-3">Views This Week</h5>
                            <canvas id="viewsChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                    
                    <!-- Calendar Widget -->
                    <div class="col-md-12 mt-4">
                        <div class="calendar-widget">
                            <div class="calendar-header">
                                <h5 class="mb-3">
                                    <i class="fas fa-calendar-alt"></i> News Calendar Filter
                                </h5>
                                <div class="d-flex gap-3 align-items-center">
                                    <div class="calendar-display position-relative">
                                        <div class="date-display" id="calendar-dropdown">
                                            <span class="english-date" id="english-date">July 30, 2025 (Tuesday)</span>
                                            <span class="bangla-date" id="bangla-date">৩০ জুলাই, ২০২৫ (মঙ্গলবার)</span>
                                            <i class="fas fa-chevron-down ms-2"></i>
                                        </div>
                                        
                                        <!-- Calendar Modal -->
                                        <div class="calendar-modal" id="calendar-modal" style="display: none;">
                                            <div class="calendar-content">
                                                <div class="calendar-nav">
                                                    <button class="btn btn-sm btn-outline-secondary" id="prev-month">
                                                        <i class="fas fa-chevron-left"></i>
                                                    </button>
                                                    <span class="month-year" id="current-month-year">July 2025</span>
                                                    <button class="btn btn-sm btn-outline-secondary" id="next-month">
                                                        <i class="fas fa-chevron-right"></i>
                                                    </button>
                                                </div>
                                                <div class="calendar-grid" id="calendar-grid">
                                                    <!-- Calendar days will be generated here -->
                                                </div>
                                                <div class="calendar-footer">
                                                    <button class="btn btn-sm btn-secondary" id="calendar-today">Today</button>
                                                    <button class="btn btn-sm btn-success" id="calendar-close">Done</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="language-toggle">
                                        <button class="btn btn-sm btn-outline-primary" id="lang-toggle">
                                            <span id="lang-text">বাংলা</span>
                                        </button>
                                    </div>
                                    <div class="filter-controls">
                                        <select class="form-select form-select-sm" id="category-filter">
                                            <option value="">All Categories</option>
                                        </select>
                                        <button class="btn btn-sm btn-primary" id="apply-date-filter">
                                            <i class="fas fa-search"></i> Filter News
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Filtered News Results -->
                            <div class="filtered-news-section" id="filtered-news-section" style="display: none;">
                                <div class="news-results-header">
                                    <h6>News for <span id="selected-date-display"></span></h6>
                                    <span class="news-count" id="news-count">0 articles found</span>
                                </div>
                                <div class="news-results-grid" id="news-results">
                                    <!-- Filtered news will appear here -->
                                </div>
                                <div class="news-pagination" id="news-pagination">
                                    <!-- Pagination for filtered news -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Posts Table -->
                <div class="row g-4 mt-2">
                    <div class="col-12">
                        <div class="news-table">
                            <div class="table-header">
                                <h5 class="mb-0">Recent Posts</h5>
                                <div class="d-flex gap-2">
                                    <select class="form-select form-select-sm" id="filter-status">
                                        <option value="">All Status</option>
                                        <option value="published">Published</option>
                                        <option value="draft">Draft</option>
                                        <option value="pending">Pending</option>
                                    </select>
                                    <select class="form-select form-select-sm" id="filter-category">
                                        <option value="">All Categories</option>
                                        <!-- Categories loaded via AJAX -->
                                    </select>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0" id="posts-table">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="5%">
                                                <input type="checkbox" id="select-all">
                                            </th>
                                            <th width="40%">Title</th>
                                            <th width="15%">Category</th>
                                            <th width="10%">Status</th>
                                            <th width="10%">Views</th>
                                            <th width="10%">Date</th>
                                            <th width="10%">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="posts-tbody">
                                        <!-- Posts loaded via AJAX -->
                                    </tbody>
                                </table>
                            </div>
                            <div class="p-3 border-top">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex gap-2">
                                        <select class="form-select form-select-sm" id="bulk-action">
                                            <option value="">Bulk Actions</option>
                                            <option value="publish">Publish</option>
                                            <option value="draft">Move to Draft</option>
                                            <option value="delete">Delete</option>
                                        </select>
                                        <button class="btn btn-sm btn-outline-primary" id="apply-bulk">
                                            Apply
                                        </button>
                                    </div>
                                    <nav>
                                        <ul class="pagination pagination-sm mb-0" id="pagination">
                                            <!-- Pagination loaded via AJAX -->
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modals -->
    
    <!-- Breaking News Modal -->
    <div class="modal fade" id="breakingNewsModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Breaking News</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="breaking-news-form">
                        <div class="mb-3">
                            <label class="form-label">Breaking News Text</label>
                            <textarea class="form-control" name="breaking_text" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Priority</label>
                            <select class="form-select" name="priority">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Link to Post (Optional)</label>
                            <select class="form-select" name="post_id">
                                <option value="">Select Post</option>
                                <!-- Posts loaded via AJAX -->
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="save-breaking-news">
                        <i class="fas fa-broadcast-tower"></i> Publish Breaking News
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Create Post Modal -->
    <div class="modal fade" id="quickPostModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Quick Create Post</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="quick-post-form">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" name="title" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Category</label>
                                <select class="form-select" name="category_id" required>
                                    <option value="">Select Category</option>
                                    <!-- Categories loaded via AJAX -->
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status">
                                    <option value="draft">Draft</option>
                                    <option value="published">Published</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Content</label>
                            <textarea class="form-control" name="content" rows="8" required></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Featured Image URL</label>
                                <input type="url" class="form-control" name="featured_image">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Location</label>
                                <input type="text" class="form-control" name="location">
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_breaking" id="is_breaking">
                                <label class="form-check-label" for="is_breaking">
                                    Mark as Breaking News
                                </label>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="save-quick-post">
                        <i class="fas fa-save"></i> Save Post
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        // Pass data to JavaScript
        var ajaxurl = '<?php echo admin_url('admin-ajax.php'); ?>';
        var hybrid_nonce = '<?php echo wp_create_nonce('hybrid_news_nonce'); ?>';
        
        // Dashboard JavaScript
        $(document).ready(function() {
            loadDashboardData();
            initEventHandlers();
            initCharts();
            initCalendarWidget();
            
            // Auto-refresh every 5 minutes
            setInterval(loadDashboardData, 300000);
        });
        
        // Calendar Widget Implementation
        let currentCalendarDate = new Date();
        let selectedDate = new Date();
        let currentLanguage = 'english'; // 'english' or 'bangla'
        
        // Bangla month names
        const banglaMonths = [
            'জানুয়ারি', 'ফেব্রুয়ারি', 'মার্চ', 'এপ্রিল', 'মে', 'জুন',
            'জুলাই', 'আগস্ট', 'সেপ্টেম্বর', 'অক্টোবর', 'নভেম্বর', 'ডিসেম্বর'
        ];
        
        // Bangla day names
        const banglaDays = ['রবি', 'সোম', 'মঙ্গল', 'বুধ', 'বৃহ', 'শুক্র', 'শনি'];
        const banglaFullDays = ['রবিবার', 'সোমবার', 'মঙ্গলবার', 'বুধবার', 'বৃহস্পতিবার', 'শুক্রবার', 'শনিবার'];
        
        // Bangla numbers
        const banglaNumbers = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
        
        function initCalendarWidget() {
            updateDateDisplay();
            
            // Calendar dropdown toggle
            $('#calendar-dropdown').on('click', function() {
                toggleCalendarModal();
            });
            
            // Language toggle
            $('#lang-toggle').on('click', function() {
                toggleLanguage();
            });
            
            // Calendar navigation
            $('#prev-month').on('click', function() {
                currentCalendarDate.setMonth(currentCalendarDate.getMonth() - 1);
                generateCalendar();
            });
            
            $('#next-month').on('click', function() {
                currentCalendarDate.setMonth(currentCalendarDate.getMonth() + 1);
                generateCalendar();
            });
            
            // Calendar controls
            $('#calendar-today').on('click', function() {
                selectedDate = new Date();
                currentCalendarDate = new Date();
                updateDateDisplay();
                generateCalendar();
            });
            
            $('#calendar-close').on('click', function() {
                hideCalendarModal();
            });
            
            // Apply date filter
            $('#apply-date-filter').on('click', function() {
                applyDateFilter();
            });
            
            // Close calendar when clicking outside
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.calendar-display').length) {
                    hideCalendarModal();
                }
            });
            
            generateCalendar();
            loadCategoriesForFilter();
        }
        
        function toggleCalendarModal() {
            const modal = $('#calendar-modal');
            if (modal.is(':visible')) {
                hideCalendarModal();
            } else {
                showCalendarModal();
            }
        }
        
        function showCalendarModal() {
            $('#calendar-modal').show();
            generateCalendar();
        }
        
        function hideCalendarModal() {
            $('#calendar-modal').hide();
        }
        
        function toggleLanguage() {
            currentLanguage = currentLanguage === 'english' ? 'bangla' : 'english';
            updateDateDisplay();
            generateCalendar();
            
            const langText = currentLanguage === 'english' ? 'বাংলা' : 'English';
            $('#lang-text').text(langText);
        }
        
        function updateDateDisplay() {
            const englishDate = formatEnglishDate(selectedDate);
            const banglaDate = formatBanglaDate(selectedDate);
            
            $('#english-date').text(englishDate);
            $('#bangla-date').text(banglaDate);
        }
        
        function formatEnglishDate(date) {
            const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            const months = ['January', 'February', 'March', 'April', 'May', 'June',
                          'July', 'August', 'September', 'October', 'November', 'December'];
            
            const dayName = days[date.getDay()];
            const monthName = months[date.getMonth()];
            const day = date.getDate();
            const year = date.getFullYear();
            
            return `${monthName} ${day}, ${year} (${dayName})`;
        }
        
        function formatBanglaDate(date) {
            const dayName = banglaFullDays[date.getDay()];
            const monthName = banglaMonths[date.getMonth()];
            const day = convertToBanglaNumber(date.getDate());
            const year = convertToBanglaNumber(date.getFullYear());
            
            return `${day} ${monthName}, ${year} (${dayName})`;
        }
        
        function convertToBanglaNumber(num) {
            return num.toString().split('').map(digit => banglaNumbers[parseInt(digit)]).join('');
        }
        
        function generateCalendar() {
            const year = currentCalendarDate.getFullYear();
            const month = currentCalendarDate.getMonth();
            
            // Update month-year display
            const monthYear = currentLanguage === 'english' 
                ? `${new Date(year, month).toLocaleDateString('en-US', { month: 'long', year: 'numeric' })}`
                : `${banglaMonths[month]} ${convertToBanglaNumber(year)}`;
            
            $('#current-month-year').text(monthYear);
            
            // Generate calendar grid
            let calendarHTML = '';
            
            // Day headers
            const dayHeaders = currentLanguage === 'english' 
                ? ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']
                : banglaDays;
            
            dayHeaders.forEach(day => {
                calendarHTML += `<div class="calendar-day-header">${day}</div>`;
            });
            
            // Get first day of month and number of days
            const firstDay = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            const daysInPrevMonth = new Date(year, month, 0).getDate();
            
            // Previous month's trailing days
            for (let i = firstDay - 1; i >= 0; i--) {
                const day = daysInPrevMonth - i;
                const displayDay = currentLanguage === 'english' ? day : convertToBanglaNumber(day);
                calendarHTML += `<div class="calendar-day other-month">${displayDay}</div>`;
            }
            
            // Current month's days
            for (let day = 1; day <= daysInMonth; day++) {
                const date = new Date(year, month, day);
                const isSelected = date.toDateString() === selectedDate.toDateString();
                const isToday = date.toDateString() === new Date().toDateString();
                const hasNews = Math.random() > 0.7; // Simulate news availability
                
                const displayDay = currentLanguage === 'english' ? day : convertToBanglaNumber(day);
                
                let classes = 'calendar-day';
                if (isSelected) classes += ' active';
                if (hasNews) classes += ' has-news';
                
                calendarHTML += `<div class="${classes}" data-date="${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}">${displayDay}</div>`;
            }
            
            // Next month's leading days
            const totalCells = Math.ceil((firstDay + daysInMonth) / 7) * 7;
            const remainingCells = totalCells - (firstDay + daysInMonth);
            
            for (let day = 1; day <= remainingCells; day++) {
                const displayDay = currentLanguage === 'english' ? day : convertToBanglaNumber(day);
                calendarHTML += `<div class="calendar-day other-month">${displayDay}</div>`;
            }
            
            $('#calendar-grid').html(calendarHTML);
            
            // Add click handlers for date selection
            $('.calendar-day').not('.other-month').on('click', function() {
                const dateStr = $(this).data('date');
                if (dateStr) {
                    selectedDate = new Date(dateStr);
                    updateDateDisplay();
                    $('.calendar-day').removeClass('active');
                    $(this).addClass('active');
                }
            });
        }
        
        function loadCategoriesForFilter() {
            $.post(ajaxurl, {
                action: 'hybrid_get_categories',
                nonce: hybrid_nonce
            }, function(response) {
                if (response.success) {
                    let options = '<option value="">All Categories</option>';
                    response.data.forEach(function(category) {
                        options += `<option value="${category.id}">${category.name}</option>`;
                    });
                    $('#category-filter').html(options);
                }
            });
        }
        
        function applyDateFilter() {
            const selectedDateStr = selectedDate.toISOString().split('T')[0];
            const categoryId = $('#category-filter').val();
            
            // Show loading
            $('#filtered-news-section').show();
            $('#news-results').html('<div class="text-center p-4"><i class="fas fa-spinner fa-spin"></i> Loading news...</div>');
            
            // Update selected date display
            const displayDate = currentLanguage === 'english' 
                ? formatEnglishDate(selectedDate)
                : formatBanglaDate(selectedDate);
            $('#selected-date-display').text(displayDate);
            
            $.post(ajaxurl, {
                action: 'hybrid_get_news_by_date',
                date: selectedDateStr,
                category_id: categoryId,
                exclude_breaking: true,
                nonce: hybrid_nonce
            }, function(response) {
                if (response.success) {
                    displayFilteredNews(response.data);
                    $('#news-count').text(`${response.data.length} articles found`);
                } else {
                    $('#news-results').html('<div class="text-center p-4 text-muted">No news found for this date.</div>');
                    $('#news-count').text('0 articles found');
                }
            });
            
            hideCalendarModal();
        }
        
        function displayFilteredNews(newsItems) {
            if (newsItems.length === 0) {
                $('#news-results').html('<div class="text-center p-4 text-muted">No news found for this date.</div>');
                return;
            }
            
            let html = '';
            newsItems.forEach(function(news) {
                const publishDate = new Date(news.publish_time);
                const formattedDate = publishDate.toLocaleDateString('en-US', {
                    month: 'short',
                    day: 'numeric',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });
                
                html += `
                    <div class="news-item-card">
                        ${news.featured_image ? `<img src="${news.featured_image}" alt="${news.title}" style="width: 100%; height: 150px; object-fit: cover; border-radius: 6px; margin-bottom: 10px;">` : ''}
                        <a href="/news/${news.slug}" class="news-item-title" target="_blank">
                            ${news.title}
                        </a>
                        <div class="news-item-meta">
                            <span class="category" style="color: ${news.category_color || '#666'}">
                                <i class="fas fa-tag"></i> ${news.category_name || 'Uncategorized'}
                            </span>
                            <span class="date">
                                <i class="fas fa-clock"></i> ${formattedDate}
                            </span>
                            <span class="views">
                                <i class="fas fa-eye"></i> ${news.view_count || 0} views
                            </span>
                        </div>
                        ${news.excerpt ? `<div class="news-item-excerpt">${news.excerpt.substring(0, 120)}...</div>` : ''}
                    </div>
                `;
            });
            
            $('#news-results').html(html);
        }
        
        function loadDashboardData() {
            // Load statistics
            loadStatistics();
            
            // Load recent activity
            loadRecentActivity();
            
            // Load recent posts
            loadRecentPosts();
            
            // Check for breaking news
            checkBreakingNews();
        }
        
        function loadStatistics() {
            $.post(ajaxurl, {
                action: 'hybrid_get_dashboard_stats',
                nonce: hybrid_nonce
            }, function(response) {
                if (response.success) {
                    const stats = response.data;
                    $('#total-posts').text(stats.total_posts);
                    $('#total-views').text(stats.total_views.toLocaleString());
                    $('#live-streams').text(stats.live_streams);
                    $('#newsletter-subs').text(stats.newsletter_subs);
                }
            });
        }
        
        function loadRecentActivity() {
            $.post(ajaxurl, {
                action: 'hybrid_get_recent_activity',
                nonce: hybrid_nonce
            }, function(response) {
                if (response.success) {
                    displayRecentActivity(response.data);
                }
            });
        }
        
        function displayRecentActivity(activities) {
            let html = '';
            activities.forEach(function(activity) {
                html += `
                    <div class="activity-item">
                        <div class="activity-icon ${activity.type}">
                            <i class="fas ${getActivityIcon(activity.type)}"></i>
                        </div>
                        <div class="activity-content">
                            <div class="activity-title">${activity.title}</div>
                            <div class="activity-meta">${activity.time_ago}</div>
                        </div>
                    </div>
                `;
            });
            $('#activity-list').html(html);
        }
        
        function getActivityIcon(type) {
            const icons = {
                news: 'fa-newspaper',
                stream: 'fa-video',
                user: 'fa-user',
                comment: 'fa-comment'
            };
            return icons[type] || 'fa-circle';
        }
        
        function initEventHandlers() {
            // Breaking news modal
            $('#add-breaking-news').on('click', function() {
                $('#breakingNewsModal').modal('show');
            });
            
            // Quick post modal
            $('#create-post').on('click', function() {
                $('#quickPostModal').modal('show');
            });
            
            // Save breaking news
            $('#save-breaking-news').on('click', function() {
                saveBreakingNews();
            });
            
            // Save quick post
            $('#save-quick-post').on('click', function() {
                saveQuickPost();
            });
            
            // Refresh data
            $('#refresh-data').on('click', function() {
                loadDashboardData();
            });
            
            // Bulk actions
            $('#apply-bulk').on('click', function() {
                applyBulkAction();
            });
        }
        
        function initCharts() {
            const ctx = document.getElementById('viewsChart').getContext('2d');
            
            // Sample data - in real implementation, load from server
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    datasets: [{
                        label: 'Views',
                        data: [1200, 1900, 3000, 5000, 2300, 3200, 4100],
                        borderColor: '#667eea',
                        backgroundColor: 'rgba(102, 126, 234, 0.1)',
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }
        
        function saveBreakingNews() {
            const formData = new FormData(document.getElementById('breaking-news-form'));
            
            $.post(ajaxurl, {
                action: 'hybrid_save_breaking_news',
                breaking_text: formData.get('breaking_text'),
                priority: formData.get('priority'),
                post_id: formData.get('post_id'),
                nonce: hybrid_nonce
            }, function(response) {
                if (response.success) {
                    $('#breakingNewsModal').modal('hide');
                    showNotification('Breaking news published!', 'success');
                    loadDashboardData();
                } else {
                    showNotification('Failed to publish breaking news', 'error');
                }
            });
        }
        
        function showNotification(message, type) {
            // Simple notification system
            const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
            const notification = $(`
                <div class="alert ${alertClass} alert-dismissible fade show position-fixed" 
                     style="top: 20px; right: 20px; z-index: 9999;">
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `);
            
            $('body').append(notification);
            
            setTimeout(() => {
                notification.alert('close');
            }, 5000);
        }
    </script>
</body>
</html>
