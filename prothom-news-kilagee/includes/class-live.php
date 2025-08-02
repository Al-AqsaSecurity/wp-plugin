<?php
/**
 * Live streaming functionality
 *
 * @package HybridNewsLive
 */

class Hybrid_News_Live_Live {

    public function __construct() {
        add_action('init', array($this, 'init'));
    }

    public function init() {
        // Initialize live streaming functionality
    }

    /**
     * Get live streams
     */
    public function get_streams($args = array()) {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $defaults = array(
            'limit' => 10,
            'offset' => 0,
            'status' => null,
            'is_featured' => null,
            'order_by' => 'start_time',
            'order' => 'DESC'
        );
        
        $args = wp_parse_args($args, $defaults);
        
        $where_conditions = array();
        $where_values = array();
        
        if ($args['status']) {
            $where_conditions[] = "status = %s";
            $where_values[] = $args['status'];
        }
        
        if ($args['is_featured'] !== null) {
            $where_conditions[] = "is_featured = %d";
            $where_values[] = $args['is_featured'];
        }
        
        $where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';
        
        $sql = "SELECT * FROM {$table_prefix}live_streams 
                {$where_clause}
                ORDER BY {$args['order_by']} {$args['order']}
                LIMIT %d OFFSET %d";
        
        $where_values[] = $args['limit'];
        $where_values[] = $args['offset'];
        
        if (!empty($where_values)) {
            return $wpdb->get_results($wpdb->prepare($sql, $where_values));
        } else {
            return $wpdb->get_results($sql);
        }
    }

    /**
     * Get single stream
     */
    public function get_stream($stream_id) {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        return $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$table_prefix}live_streams WHERE id = %d",
            $stream_id
        ));
    }

    /**
     * Get currently live streams
     */
    public function get_live_streams() {
        return $this->get_streams(array(
            'status' => 'live',
            'order_by' => 'viewer_count',
            'order' => 'DESC'
        ));
    }

    /**
     * Get scheduled streams
     */
    public function get_scheduled_streams() {
        return $this->get_streams(array(
            'status' => 'scheduled',
            'order_by' => 'start_time',
            'order' => 'ASC'
        ));
    }

    /**
     * Get stream highlights
     */
    public function get_stream_highlights($stream_id) {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        return $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM {$table_prefix}highlights 
             WHERE stream_id = %d AND is_active = 1 
             ORDER BY priority DESC, created_at DESC",
            $stream_id
        ));
    }

    /**
     * Create new stream
     */
    public function create_stream($data) {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $defaults = array(
            'title' => '',
            'description' => '',
            'stream_url' => '',
            'embed_code' => '',
            'thumbnail' => '',
            'status' => 'scheduled',
            'is_featured' => 0,
            'viewer_count' => 0,
            'start_time' => null,
            'end_time' => null
        );
        
        $data = wp_parse_args($data, $defaults);
        
        $result = $wpdb->insert("{$table_prefix}live_streams", $data);
        
        if ($result) {
            return $wpdb->insert_id;
        }
        
        return false;
    }

    /**
     * Update stream
     */
    public function update_stream($stream_id, $data) {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        return $wpdb->update("{$table_prefix}live_streams", $data, array('id' => $stream_id));
    }

    /**
     * Delete stream
     */
    public function delete_stream($stream_id) {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        // Delete related highlights
        $wpdb->delete("{$table_prefix}highlights", array('stream_id' => $stream_id));
        
        // Delete the stream
        return $wpdb->delete("{$table_prefix}live_streams", array('id' => $stream_id));
    }

    /**
     * Start stream (set status to live)
     */
    public function start_stream($stream_id) {
        return $this->update_stream($stream_id, array(
            'status' => 'live',
            'start_time' => current_time('mysql')
        ));
    }

    /**
     * End stream
     */
    public function end_stream($stream_id) {
        return $this->update_stream($stream_id, array(
            'status' => 'ended',
            'end_time' => current_time('mysql')
        ));
    }

    /**
     * Increment viewer count
     */
    public function increment_viewer_count($stream_id) {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        return $wpdb->query($wpdb->prepare(
            "UPDATE {$table_prefix}live_streams SET viewer_count = viewer_count + 1 WHERE id = %d",
            $stream_id
        ));
    }

    /**
     * Add stream highlight
     */
    public function add_highlight($data) {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        $defaults = array(
            'post_id' => null,
            'stream_id' => null,
            'short_text' => '',
            'priority' => 1,
            'is_active' => 1
        );
        
        $data = wp_parse_args($data, $defaults);
        
        $result = $wpdb->insert("{$table_prefix}highlights", $data);
        
        if ($result) {
            return $wpdb->insert_id;
        }
        
        return false;
    }

    /**
     * Update highlight
     */
    public function update_highlight($highlight_id, $data) {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        return $wpdb->update("{$table_prefix}highlights", $data, array('id' => $highlight_id));
    }

    /**
     * Delete highlight
     */
    public function delete_highlight($highlight_id) {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        return $wpdb->delete("{$table_prefix}highlights", array('id' => $highlight_id));
    }

    /**
     * Get all highlights (breaking news ticker)
     */
    public function get_breaking_highlights($limit = 10) {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        return $wpdb->get_results($wpdb->prepare(
            "SELECT h.*, p.title as post_title, p.slug as post_slug, s.title as stream_title
             FROM {$table_prefix}highlights h
             LEFT JOIN {$table_prefix}posts p ON h.post_id = p.id
             LEFT JOIN {$table_prefix}live_streams s ON h.stream_id = s.id
             WHERE h.is_active = 1
             ORDER BY h.priority DESC, h.created_at DESC
             LIMIT %d",
            $limit
        ));
    }

    /**
     * Generate stream embed code
     */
    public function generate_embed_code($stream_url, $width = 800, $height = 450) {
        // YouTube
        if (strpos($stream_url, 'youtube.com') !== false || strpos($stream_url, 'youtu.be') !== false) {
            preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $stream_url, $matches);
            if (isset($matches[1])) {
                $video_id = $matches[1];
                return '<iframe width="' . $width . '" height="' . $height . '" src="https://www.youtube.com/embed/' . $video_id . '?autoplay=1" frameborder="0" allowfullscreen></iframe>';
            }
        }
        
        // Vimeo
        if (strpos($stream_url, 'vimeo.com') !== false) {
            preg_match('/vimeo\.com\/(\d+)/', $stream_url, $matches);
            if (isset($matches[1])) {
                $video_id = $matches[1];
                return '<iframe src="https://player.vimeo.com/video/' . $video_id . '?autoplay=1" width="' . $width . '" height="' . $height . '" frameborder="0" allowfullscreen></iframe>';
            }
        }
        
        // Facebook Live
        if (strpos($stream_url, 'facebook.com') !== false) {
            return '<iframe src="https://www.facebook.com/plugins/video.php?href=' . urlencode($stream_url) . '&width=' . $width . '&height=' . $height . '&show_text=false&appId" width="' . $width . '" height="' . $height . '" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowfullscreen="true"></iframe>';
        }
        
        // Generic HTML5 video
        if (preg_match('/\.(mp4|webm|ogg)$/i', $stream_url)) {
            return '<video width="' . $width . '" height="' . $height . '" controls autoplay><source src="' . esc_url($stream_url) . '" type="video/mp4">Your browser does not support the video tag.</video>';
        }
        
        // HLS streams
        if (strpos($stream_url, '.m3u8') !== false) {
            return '<video width="' . $width . '" height="' . $height . '" controls autoplay data-hls-url="' . esc_url($stream_url) . '">Your browser does not support HLS streaming.</video>';
        }
        
        // RTMP or other streams - return basic iframe
        return '<iframe src="' . esc_url($stream_url) . '" width="' . $width . '" height="' . $height . '" frameborder="0" allowfullscreen></iframe>';
    }

    /**
     * Check stream status
     */
    public function check_stream_status($stream_id) {
        $stream = $this->get_stream($stream_id);
        if (!$stream) return false;
        
        $current_time = current_time('timestamp');
        $start_time = isset($stream->start_time) ? strtotime($stream->start_time) : null;
        $end_time = isset($stream->end_time) && $stream->end_time ? strtotime($stream->end_time) : null;
        
        if (($stream->status ?? '') === 'scheduled') {
            if ($start_time && $current_time >= $start_time) {
                // Auto-start stream if scheduled time has passed
                $this->start_stream($stream_id);
                return 'live';
            }
            return 'scheduled';
        }
        
        if (($stream->status ?? '') === 'live') {
            if ($end_time && $current_time >= $end_time) {
                // Auto-end stream if end time has passed
                $this->end_stream($stream_id);
                return 'ended';
            }
            return 'live';
        }
        
        return $stream->status ?? 'unknown';
    }

    /**
     * Get stream statistics
     */
    public function get_stream_stats($stream_id) {
        $stream = $this->get_stream($stream_id);
        if (!$stream) return false;
        
        $highlights_count = count($this->get_stream_highlights($stream_id));
        
        return array(
            'viewers' => $stream->viewer_count,
            'highlights' => $highlights_count,
            'status' => $stream->status,
            'duration' => $this->calculate_stream_duration($stream)
        );
    }

    /**
     * Calculate stream duration
     */
    private function calculate_stream_duration($stream) {
        if (!$stream->start_time) return 0;
        
        $start_time = strtotime($stream->start_time);
        $end_time = $stream->end_time ? strtotime($stream->end_time) : current_time('timestamp');
        
        return $end_time - $start_time;
    }

    /**
     * Get upcoming streams
     */
    public function get_upcoming_streams($limit = 5) {
        global $wpdb;
        $table_prefix = $wpdb->prefix . HYBRID_NEWS_LIVE_DB_PREFIX;
        
        return $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM {$table_prefix}live_streams 
             WHERE status = 'scheduled' AND start_time > NOW()
             ORDER BY start_time ASC
             LIMIT %d",
            $limit
        ));
    }

    /**
     * Get past streams
     */
    public function get_past_streams($limit = 10) {
        return $this->get_streams(array(
            'status' => 'ended',
            'limit' => $limit,
            'order_by' => 'end_time',
            'order' => 'DESC'
        ));
    }
}
