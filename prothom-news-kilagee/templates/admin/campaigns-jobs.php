<?php
/**
 * Campaigns and Jobs Admin Template
 */
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap">
    <h1>Campaigns & Jobs</h1>
    
    <div style="display: flex; gap: 20px;">
        <!-- Campaigns -->
        <div style="flex: 1;">
            <div class="postbox">
                <h3 class="hndle">Newsletter Campaigns</h3>
                <div class="inside">
                    <div class="tablenav top">
                        <div class="alignright actions">
                            <a href="#" class="button button-primary">Create Campaign</a>
                        </div>
                    </div>
                    
                    <table class="wp-list-table widefat fixed striped">
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Status</th>
                                <th>Recipients</th>
                                <th>Sent Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($campaigns)): ?>
                                <?php foreach ($campaigns as $campaign): ?>
                                    <tr>
                                        <td><strong><?php echo esc_html($campaign->subject); ?></strong></td>
                                        <td><span class="status-<?php echo esc_attr($campaign->status); ?>"><?php echo esc_html(ucfirst($campaign->status)); ?></span></td>
                                        <td><?php echo number_format($campaign->recipient_count ?? 0); ?></td>
                                        <td><?php echo $campaign->sent_at ? esc_html(date('Y/m/d g:i A', strtotime($campaign->sent_at))) : 'Not sent'; ?></td>
                                        <td>
                                            <a href="#" class="button button-small">View</a>
                                            <a href="#" class="button button-small">Edit</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5">No campaigns found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Background Jobs -->
        <div style="flex: 1;">
            <div class="postbox">
                <h3 class="hndle">Background Jobs</h3>
                <div class="inside">
                    <table class="wp-list-table widefat fixed striped">
                        <thead>
                            <tr>
                                <th>Job Type</th>
                                <th>Status</th>
                                <th>Progress</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($jobs)): ?>
                                <?php foreach ($jobs as $job): ?>
                                    <tr>
                                        <td><?php echo esc_html($job->job_type); ?></td>
                                        <td><span class="status-<?php echo esc_attr($job->status); ?>"><?php echo esc_html(ucfirst($job->status)); ?></span></td>
                                        <td>
                                            <div style="background: #f0f0f0; border-radius: 10px; height: 20px; position: relative;">
                                                <div style="background: #007cba; height: 100%; width: <?php echo esc_attr($job->progress ?? 0); ?>%; border-radius: 10px;"></div>
                                                <span style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-size: 11px;">
                                                    <?php echo esc_html(($job->progress ?? 0) . '%'); ?>
                                                </span>
                                            </div>
                                        </td>
                                        <td><?php echo esc_html(date('Y/m/d g:i A', strtotime($job->created_at))); ?></td>
                                        <td>
                                            <a href="#" class="button button-small">View Log</a>
                                            <?php if ($job->status === 'running'): ?>
                                                <a href="#" class="button button-small">Cancel</a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5">No background jobs found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.status-draft { color: #666; }
.status-scheduled { color: #ff6900; font-weight: bold; }
.status-sent { color: #46b450; font-weight: bold; }
.status-running { color: #007cba; font-weight: bold; }
.status-completed { color: #46b450; font-weight: bold; }
.status-failed { color: #dc3232; font-weight: bold; }
</style>
