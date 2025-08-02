<?php
/**
 * User Submissions Admin Template
 */
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap">
    <h1>User Submissions</h1>
    
    <table class="wp-list-table widefat fixed striped">
        <thead>
            <tr>
                <th>Title</th>
                <th>Submitted By</th>
                <th>Status</th>
                <th>Submitted Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($submissions)): ?>
                <?php foreach ($submissions as $submission): ?>
                    <tr>
                        <td><strong><?php echo esc_html($submission->title); ?></strong></td>
                        <td><?php echo esc_html($submission->user_name ?: 'Anonymous'); ?></td>
                        <td><span class="status-<?php echo esc_attr($submission->approval_status); ?>"><?php echo esc_html(ucfirst($submission->approval_status)); ?></span></td>
                        <td><?php echo esc_html(date('Y/m/d g:i A', strtotime($submission->submitted_at))); ?></td>
                        <td>
                            <a href="#" class="button button-small view-submission" data-id="<?php echo esc_attr($submission->id); ?>">View</a>
                            <?php if ($submission->approval_status === 'pending'): ?>
                                <a href="#" class="button button-small approve-submission" data-id="<?php echo esc_attr($submission->id); ?>">Approve</a>
                                <a href="#" class="button button-small reject-submission" data-id="<?php echo esc_attr($submission->id); ?>">Reject</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">No user submissions found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<style>
.status-pending { color: #ff6900; font-weight: bold; }
.status-approved { color: #46b450; font-weight: bold; }
.status-rejected { color: #dc3232; font-weight: bold; }
</style>
