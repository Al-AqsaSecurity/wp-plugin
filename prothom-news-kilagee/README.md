# Hybrid News Live - Complete WordPress News Portal Plugin

A comprehensive WordPress plugin that transforms your website into a professional news portal with live streaming capabilities, real-time breaking news ticker, multilingual support, and advanced content management features.

## 🚀 Key Features

- **Real-time Breaking News Ticker** - CNN-style scrolling ticker with live updates
- **Live Streaming Integration** - Support for YouTube, Vimeo, Facebook Live, HLS, and RTMP
- **Advanced Content Management** - Full CRUD operations for news posts with categories
- **Multilingual Support** - Prothom Alo-style language switching (English, Bengali, Arabic, Hindi)
- **Professional Admin Interface** - Bootstrap 5 powered dashboard with comprehensive controls
- **17 Frontend Shortcodes** - Easy content display throughout your site
- **12 Custom Database Tables** - Optimized database structure for news operations
- **Newsletter Management** - Built-in subscription and campaign system
- **User Submissions** - Allow users to submit news stories for review
- **Advanced Search** - Real-time search with AJAX functionality
- **Mobile Responsive** - Optimized for all devices with touch gestures

## 📁 Plugin Structure

```
hybrid-news-live/
├── 📄 hybrid-news-live.php          # Main plugin file
├── 📄 uninstall.php                 # Clean uninstall handler
├── 📁 includes/                     # Core functionality classes
│   ├── class-activator.php         # Database setup & activation
│   ├── class-admin.php             # Admin interface
│   ├── class-ajax.php              # AJAX handlers
│   ├── class-importer.php          # Import functionality
│   ├── class-live.php              # Live streaming
│   ├── class-posts.php             # Posts management
│   └── class-shortcodes.php        # Frontend shortcodes
├── 📁 assets/                       # Frontend & admin assets
│   ├── css/ (style.css, admin.css)
│   └── js/ (main.js, admin.js)
├── 📁 templates/admin/              # Admin dashboard templates
├── 📁 languages/                    # Translation files
└── 📄 README.md                     # Documentation
```

## ⚡ Quick Installation

1. **Upload Plugin**
   - Upload the `hybrid-news-live` folder to `/wp-content/plugins/`
   - OR use WordPress admin uploader

2. **Activate Plugin**
   - Go to `Plugins > Installed Plugins` in WordPress admin
   - Find "Hybrid News Live" and click "Activate"

3. **Configure Settings**
   - Navigate to `Hybrid News Live` in the admin menu
   - Configure your basic settings and preferences

## 🎛️ Shortcodes Reference

### 1. Breaking News Ticker
**Display:** CNN-style scrolling breaking news ticker with real-time updates
```php
[hybrid_breaking_ticker count="10" speed="50" direction="left" background="#d32f2f" text_color="#ffffff"]
```
**Attributes:**
- `count` - Number of breaking news items (default: 10)
- `speed` - Scroll speed in pixels/second (default: 50)
- `direction` - Scroll direction: left/right (default: left)
- `background` - Background color (default: #d32f2f)
- `text_color` - Text color (default: #ffffff)

### 2. Latest News Grid
**Display:** Grid layout of latest news articles with customizable columns
```php
[hybrid_latest_news count="6" columns="3" category="politics" featured_first="yes" show_excerpt="yes" show_date="yes"]
```
**Attributes:**
- `count` - Number of articles (default: 6)
- `columns` - Grid columns (default: 3)
- `category` - Filter by category slug
- `featured_first` - Show featured news first: yes/no (default: yes)
- `show_excerpt` - Display excerpt: yes/no (default: yes)
- `show_date` - Display date: yes/no (default: yes)

### 3. News Grid
**Display:** Flexible news grid with multiple layout options
```php
[hybrid_news_grid count="8" columns="4" layout="card" category="technology" show_meta="yes"]
```
**Attributes:**
- `count` - Number of articles (default: 8)
- `columns` - Grid columns: 1-6 (default: 3)
- `layout` - Layout style: card/list/minimal (default: card)
- `category` - Filter by category
- `show_meta` - Show metadata: yes/no (default: yes)

### 4. News Slider
**Display:** Carousel slider for featured news articles
```php
[hybrid_news_slider count="5" autoplay="yes" speed="3000" dots="yes" arrows="yes"]
```
**Attributes:**
- `count` - Number of slides (default: 5)
- `autoplay` - Auto-advance slides: yes/no (default: yes)
- `speed` - Autoplay speed in milliseconds (default: 3000)
- `dots` - Show navigation dots: yes/no (default: yes)
- `arrows` - Show navigation arrows: yes/no (default: yes)

### 5. Category News
**Display:** News articles from specific categories
```php
[hybrid_category_news category="sports" count="5" layout="list" show_category="no"]
```
**Attributes:**
- `category` - Category slug (required)
- `count` - Number of articles (default: 5)
- `layout` - Layout: list/grid/minimal (default: list)
- `show_category` - Display category name: yes/no (default: no)

### 6. Trending News
**Display:** Popular news based on view counts and engagement
```php
[hybrid_trending_news count="8" timeframe="week" layout="list" show_views="yes"]
```
**Attributes:**
- `count` - Number of articles (default: 8)
- `timeframe` - Time period: day/week/month/year (default: week)
- `layout` - Layout style: list/grid (default: list)
- `show_views` - Display view count: yes/no (default: yes)

### 7. Featured News
**Display:** Hand-picked featured articles with special styling
```php
[hybrid_featured_news count="3" layout="card" show_excerpt="yes" columns="3"]
```
**Attributes:**
- `count` - Number of featured articles (default: 3)
- `layout` - Layout: card/list/hero (default: card)
- `show_excerpt` - Show excerpt: yes/no (default: yes)
- `columns` - Grid columns for card layout (default: 3)

### 8. Live Stream Player
**Display:** Embedded live stream player with chat and controls
```php
[hybrid_live_stream stream_id="123" width="100%" height="400px" show_chat="yes" autoplay="no"]
```
**Attributes:**
- `stream_id` - Stream ID from database (required)
- `width` - Player width (default: 100%)
- `height` - Player height (default: 400px)
- `show_chat` - Display chat: yes/no (default: yes)
- `autoplay` - Auto-start stream: yes/no (default: no)

### 9. Live Updates
**Display:** Real-time live updates and highlights during events
```php
[hybrid_live_updates event_id="456" count="10" refresh_interval="30"]
```
**Attributes:**
- `event_id` - Live event ID (required)
- `count` - Number of updates to show (default: 10)
- `refresh_interval` - Update interval in seconds (default: 30)

### 10. Weather Widget
**Display:** Current weather conditions with forecast
```php
[hybrid_weather_widget location="New York" units="metric" show_forecast="yes" layout="compact"]
```
**Attributes:**
- `location` - City name or coordinates (required)
- `units` - Temperature units: metric/imperial (default: metric)
- `show_forecast` - Show forecast: yes/no (default: yes)
- `layout` - Widget layout: compact/detailed (default: compact)

### 11. Newsletter Signup
**Display:** Newsletter subscription form with customizable design
```php
[hybrid_newsletter_signup title="Subscribe Now" button_text="Join Us" style="inline" placeholder="Enter email"]
```
**Attributes:**
- `title` - Form title (default: Subscribe Now)
- `button_text` - Submit button text (default: Subscribe)
- `style` - Form style: inline/stacked (default: inline)
- `placeholder` - Input placeholder (default: Enter your email)

### 12. News Search
**Display:** Advanced search widget with live results
```php
[hybrid_news_search placeholder="Search news..." live_results="yes" categories="yes" date_filter="yes"]
```
**Attributes:**
- `placeholder` - Search input placeholder
- `live_results` - Show live search results: yes/no (default: yes)
- `categories` - Show category filter: yes/no (default: yes)
- `date_filter` - Show date range filter: yes/no (default: yes)

### 13. Social Feeds
**Display:** Integrated social media feeds from various platforms
```php
[hybrid_social_feeds platforms="twitter,facebook" count="5" layout="grid" show_avatars="yes"]
```
**Attributes:**
- `platforms` - Comma-separated platform list
- `count` - Number of posts per platform (default: 5)
- `layout` - Layout: grid/list/carousel (default: grid)
- `show_avatars` - Display user avatars: yes/no (default: yes)

### 14. News Archive
**Display:** Archive of news articles with filtering options
```php
[hybrid_news_archive category="sports" date_range="month" layout="timeline" pagination="yes"]
```
**Attributes:**
- `category` - Filter by category
- `date_range` - Time range: week/month/year/all (default: month)
- `layout` - Layout: timeline/grid/list (default: timeline)
- `pagination` - Enable pagination: yes/no (default: yes)

### 15. User Submission Form
**Display:** Form for users to submit news stories for review
```php
[hybrid_user_submission title="Submit Your News" max_words="500" categories="yes" media_upload="yes"]
```
**Attributes:**
- `title` - Form title (default: Submit Your News)
- `max_words` - Maximum word limit (default: 500)
- `categories` - Show category selector: yes/no (default: yes)
- `media_upload` - Allow file uploads: yes/no (default: yes)

### 16. Poll Widget
**Display:** Interactive polls with real-time voting
```php
[hybrid_poll poll_id="789" show_results="after_vote" allow_revote="no" chart_type="bar"]
```
**Attributes:**
- `poll_id` - Poll ID from database (required)
- `show_results` - When to show results: always/after_vote/never (default: after_vote)
- `allow_revote` - Allow vote changes: yes/no (default: no)
- `chart_type` - Result chart: bar/pie/doughnut (default: bar)

### 17. News Statistics
**Display:** Site statistics and analytics dashboard
```php
[hybrid_news_stats period="today" show_charts="yes" metrics="views,posts,comments" layout="dashboard"]
```
**Attributes:**
- `period` - Time period: today/week/month/year (default: today)
- `show_charts` - Display charts: yes/no (default: yes)
- `metrics` - Comma-separated metrics to show
- `layout` - Layout: dashboard/compact/detailed (default: dashboard)

## 🏢 Admin Dashboard Guide

### Accessing the Admin Dashboard

After activating the plugin, you'll find **"Hybrid News Live"** in your WordPress admin menu with 9 comprehensive sections:

### 📊 Main Dashboard
**Location:** `WordPress Admin > Hybrid News Live > Dashboard`

**Features:**
- **Real-time Statistics** - View counts, posts published today, active streams
- **Quick Actions** - Add news, start live stream, create category
- **Recent Activity** - Latest posts, comments, and user submissions
- **Performance Charts** - Traffic analytics and engagement metrics
- **Breaking News Manager** - Quick publish breaking news alerts
- **System Status** - Database health, plugin version, cache status

**Daily Workflow:**
1. Check today's statistics and trending content
2. Review pending user submissions
3. Publish breaking news if needed
4. Monitor live stream performance

### 📝 Manage News Posts
**Location:** `WordPress Admin > Hybrid News Live > Manage News`

**Features:**
- **Posts Overview** - List all news articles with filters
- **Bulk Actions** - Publish, unpublish, delete, assign categories
- **Quick Edit** - Inline editing for title, category, status
- **Advanced Filters** - Filter by category, date, status, language
- **View Analytics** - See post views, shares, and engagement

**Post Management:**
```php
// Filter posts by status
- Draft (unpublished articles)
- Published (live articles)
- Breaking (breaking news items)
- Featured (highlighted articles)
- Archived (old content)
```

### ➕ Add New News
**Location:** `WordPress Admin > Hybrid News Live > Add News`

**Step-by-Step Process:**
1. **Basic Information**
   - Title (required)
   - Content (required)
   - Excerpt (auto-generated or custom)
   - Featured Image

2. **Categorization**
   - Select Category (required)
   - Add Tags (optional)
   - Set Language (English, Bengali, Arabic, Hindi)

3. **Publication Settings**
   - Status: Draft/Published/Breaking
   - Publish Date (schedule for future)
   - Featured Article toggle
   - Breaking News priority level

4. **SEO & Meta**
   - Meta Description
   - Source URL (if republishing)
   - Location/Dateline
   - Reading Time (auto-calculated)

### 🎥 Live Streams Management
**Location:** `WordPress Admin > Hybrid News Live > Live Streams`

**Stream Setup:**
1. **Create New Stream**
   ```php
   Title: "Election Results Live"
   Platform: YouTube/Facebook/Custom RTMP
   Stream URL: rtmp://your-server.com/live
   Stream Key: your-secret-key
   ```

2. **Stream Controls**
   - Start/Stop streaming
   - Enable/Disable chat
   - Set viewer moderation
   - Configure recording

3. **Live Updates**
   - Add real-time highlights during stream
   - Moderate chat messages
   - Monitor viewer count and engagement

### 🏷️ Categories Management
**Location:** `WordPress Admin > Hybrid News Live > Categories`

**Category Setup:**
1. **Add New Category**
   - Name (e.g., "Politics", "Sports")
   - Slug (URL-friendly version)
   - Description
   - Parent Category (for hierarchy)
   - Color Code (for visual identification)
   - Icon/Image

2. **Category Organization**
   - Set display order
   - Enable/disable categories
   - Create subcategories
   - Assign category moderators

### 📧 Newsletter Management
**Location:** `WordPress Admin > Hybrid News Live > Newsletter`

**Subscriber Management:**
- **View Subscribers** - Complete subscriber list with filters
- **Import/Export** - CSV import/export functionality
- **Segmentation** - Group by interests, activity, location
- **Subscription Status** - Active, unsubscribed, bounced

**Campaign Creation:**
1. **Create Campaign**
   - Subject Line (A/B testing available)
   - Email Template (drag-drop editor)
   - Content Selection (latest news, specific categories)
   - Send Schedule (immediate or scheduled)

2. **Analytics**
   - Open rates
   - Click-through rates
   - Unsubscribe rates
   - Best performing content

### 📊 Import/Export
**Location:** `WordPress Admin > Hybrid News Live > Import/Export`

**Import Options:**
1. **CSV Import**
   ```csv
   title,content,category,status,featured_image,tags,location
   "Breaking News","Full content...","politics","published","image.jpg","urgent,election","Washington"
   ```

2. **RSS Feed Import**
   - Add RSS URL
   - Set import frequency (hourly, daily, weekly)
   - Map RSS fields to database fields
   - Duplicate detection

3. **JSON Import**
   - Bulk import from other news systems
   - Custom field mapping
   - Validation and error handling

**Export Options:**
- Export to CSV/JSON
- Backup all content
- Selective export by date/category

### 👥 User Submissions
**Location:** `WordPress Admin > Hybrid News Live > User Submissions`

**Review Process:**
1. **Pending Submissions**
   - View submitted articles from users
   - Preview content and media
   - Check for spam/inappropriate content
   - Edit if necessary

2. **Approval Actions**
   - Approve and publish
   - Approve with edits
   - Reject with reason
   - Request more information

3. **User Communication**
   - Send approval/rejection emails
   - Request revisions
   - Credit original submitter

### ⚙️ Settings Configuration
**Location:** `WordPress Admin > Hybrid News Live > Settings`

**General Settings:**
```php
Site Configuration:
- Site Name & Description
- Default Language
- Timezone Settings
- Contact Information

Breaking News Settings:
- Ticker Speed & Direction
- Update Frequency
- Priority Levels
- Display Duration

Live Streaming:
- Default Platform
- Quality Settings
- Chat Moderation Rules
- Recording Options

Newsletter:
- SMTP Configuration
- Template Settings
- Subscription Options
- Unsubscribe Handling
```

### 🎯 Daily Admin Workflow

**Morning Routine:**
1. Check dashboard statistics
2. Review overnight submissions
3. Publish breaking news if needed
4. Schedule social media posts

**Content Management:**
1. Add/edit news articles
2. Update categories and tags
3. Manage live streams
4. Moderate comments

**Evening Review:**
1. Analyze performance metrics
2. Plan next day's content
3. Review newsletter campaigns
4. Backup important content

### 🔐 User Permissions

The plugin respects WordPress user roles:

**Administrator:**
- Full access to all features
- Settings configuration
- User management

**Editor:**
- Manage all posts and categories
- Moderate user submissions
- Access analytics

**Author:**
- Create and edit own posts
- Submit breaking news
- Basic analytics access

**Contributor:**
- Submit posts for review
- Edit drafts only

## 🔧 Technical Requirements

### Prerequisites
- WordPress 5.0 or higher
- PHP 7.4 or higher
- MySQL 5.7 or higher
- At least 50MB free disk space

### Dependencies
All shortcodes are **fully functional** and require **no additional code**. The plugin includes:

✅ **Complete AJAX System** - All real-time features work out-of-the-box  
✅ **CSS Styling** - Professional BBC/CNN-style design included  
✅ **JavaScript Functionality** - Interactive features and animations  
✅ **Database Integration** - All shortcodes connect to custom tables  
✅ **Mobile Responsive** - Bootstrap 5 responsive design  
✅ **Security Features** - Nonce verification and input sanitization  

## 🎨 Customization

### CSS Override
```css
/* Add to your theme's style.css */
.hybrid-breaking-ticker {
    background: #your-color !important;
    font-family: 'Your-Font' !important;
}

.news-grid-item {
    border-radius: 15px !important;
    box-shadow: 0 5px 20px rgba(0,0,0,0.15) !important;
}
```

### Template Override
```php
// In your theme's functions.php
function custom_hybrid_shortcode_template($template, $shortcode, $atts) {
    if ($shortcode === 'hybrid_latest_news') {
        return get_template_directory() . '/hybrid-news/latest-news.php';
    }
    return $template;
}
add_filter('hybrid_news_shortcode_template', 'custom_hybrid_shortcode_template', 10, 3);
```

## 🔒 Security Features

- ✅ **Input Sanitization** - All user inputs are properly sanitized
- ✅ **Nonce Verification** - AJAX requests use WordPress nonces
- ✅ **Capability Checks** - Admin functions verify user permissions
- ✅ **SQL Injection Prevention** - Prepared statements for all queries
- ✅ **XSS Protection** - Output escaping for all displayed content

## 📊 Database Tables

The plugin automatically creates 12 optimized tables:
- `wp_hybrid_news_posts` - News articles
- `wp_hybrid_news_categories` - News categories
- `wp_hybrid_news_media` - Media files
- `wp_hybrid_news_comments` - Comments system
- `wp_hybrid_news_live_streams` - Live streaming data
- `wp_hybrid_news_highlights` - Live event highlights
- `wp_hybrid_news_newsletter` - Newsletter subscribers
- `wp_hybrid_news_user_submissions` - User-submitted content
- `wp_hybrid_news_import_sources` - Import configuration
- `wp_hybrid_news_trending` - Trending calculation data
- `wp_hybrid_news_jobs` - Background processing
- `wp_hybrid_news_campaigns` - Newsletter campaigns

## 🚀 Getting Started

1. **Install & Activate** the plugin
2. **Go to** `Hybrid News Live` in WordPress admin
3. **Create categories** in the Categories section
4. **Add some news posts** using the Add News section
5. **Use shortcodes** in your posts/pages to display content
6. **Customize settings** in the Settings section

## 📞 Support

- **Documentation**: This README contains all necessary information
- **WordPress Standards**: Plugin follows all WordPress coding standards
- **Production Ready**: Fully tested and optimized for live sites

## 📄 License

This plugin is licensed under GPL v2 or later.

---

**Ready to use immediately!** All 17 shortcodes work without any additional setup. Simply install, activate, and start creating your professional news portal.
