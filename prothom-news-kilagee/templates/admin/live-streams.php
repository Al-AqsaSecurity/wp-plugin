<?php
/**
 * Live Streams Admin Template
 */
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap">
    <h1>Live Streams Management</h1>
    
    <div class="tablenav top">
        <div class="alignright actions">
            <a href="#" class="button button-primary" id="add-stream">Add New Stream</a>
        </div>
    </div>

    <table class="wp-list-table widefat fixed striped">
        <thead>
            <tr>
                <th>Title</th>
                <th>Status</th>
                <th>Viewers</th>
                <th>Start Time</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($streams)): ?>
                <?php foreach ($streams as $stream): ?>
                    <tr>
                        <td><strong><?php echo esc_html($stream->title); ?></strong></td>
                        <td><span class="status-<?php echo esc_attr($stream->status); ?>"><?php echo esc_html(ucfirst($stream->status)); ?></span></td>
                        <td><?php echo number_format($stream->viewer_count); ?></td>
                        <td><?php echo esc_html(date('Y/m/d g:i A', strtotime($stream->start_time))); ?></td>
                        <td>
                            <a href="#" class="button button-small">Edit</a>
                            <a href="#" class="button button-small">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">No live streams found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
