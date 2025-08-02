/**
 * Admin JavaScript for Hybrid News Live
 *
 * @package    Hybrid_News_Live
 * @subpackage Hybrid_News_Live/admin/js
 * @since      1.0.0
 */

(function( $ ) {
	'use strict';

	const HybridAdminNews = {
		init: function() {
			this.initPostManagement();
			this.initBulkActions();
			this.initHighlightManagement();
			this.initCalendarAdmin();
			this.bindEvents();
		},

		initPostManagement: function() {
			// Update post status
			$(document).on('click', '.update-status-btn', function(e) {
				e.preventDefault();
				
				const $btn = $(this);
				const postId = $btn.data('post-id');
				const status = $btn.data('status');
				
				if (!postId || !status) return;
				
				$btn.prop('disabled', true).text('Updating...');
				
				$.ajax({
					url: ajaxurl,
					type: 'POST',
					data: {
						action: 'hybrid_admin_update_post_status',
						post_id: postId,
						status: status,
						nonce: hybrid_admin_ajax.nonce
					},
					success: function(response) {
						if (response.success) {
							$btn.closest('tr').find('.status-column').text(status);
							HybridAdminNews.showNotice('Status updated successfully', 'success');
						} else {
							HybridAdminNews.showNotice(response.data.message || 'Failed to update status', 'error');
						}
					},
					error: function() {
						HybridAdminNews.showNotice('Network error occurred', 'error');
					},
					complete: function() {
						$btn.prop('disabled', false).text($btn.data('original-text') || 'Update');
					}
				});
			});
			
			// Delete post
			$(document).on('click', '.delete-post-btn', function(e) {
				e.preventDefault();
				
				if (!confirm('Are you sure you want to delete this post? This action cannot be undone.')) {
					return;
				}
				
				const $btn = $(this);
				const postId = $btn.data('post-id');
				const $row = $btn.closest('tr');
				
				if (!postId) return;
				
				$btn.prop('disabled', true).text('Deleting...');
				
				$.ajax({
					url: ajaxurl,
					type: 'POST',
					data: {
						action: 'hybrid_admin_delete_post',
						post_id: postId,
						nonce: hybrid_admin_ajax.nonce
					},
					success: function(response) {
						if (response.success) {
							$row.fadeOut(400, function() {
								$(this).remove();
								HybridAdminNews.updatePostCount();
							});
							HybridAdminNews.showNotice('Post deleted successfully', 'success');
						} else {
							HybridAdminNews.showNotice(response.data.message || 'Failed to delete post', 'error');
							$btn.prop('disabled', false).text('Delete');
						}
					},
					error: function() {
						HybridAdminNews.showNotice('Network error occurred', 'error');
						$btn.prop('disabled', false).text('Delete');
					}
				});
			});
		},

		initBulkActions: function() {
			// Handle bulk action form submission
			$(document).on('submit', '#posts-filter', function(e) {
				const action = $(this).find('select[name="action"]').val();
				const action2 = $(this).find('select[name="action2"]').val();
				const bulkAction = action !== '-1' ? action : action2;
				
				if (bulkAction === '-1') {
					return true; // Let normal form submission proceed
				}
				
				e.preventDefault();
				
				const selectedPosts = [];
				$(this).find('input[name="post[]"]:checked').each(function() {
					selectedPosts.push($(this).val());
				});
				
				if (selectedPosts.length === 0) {
					alert('Please select at least one post.');
					return;
				}
				
				let confirmMessage = 'Are you sure you want to ';
				switch (bulkAction) {
					case 'delete':
						confirmMessage += 'delete the selected posts?';
						break;
					case 'publish':
						confirmMessage += 'publish the selected posts?';
						break;
					case 'draft':
						confirmMessage += 'move the selected posts to draft?';
						break;
					default:
						confirmMessage += 'perform this action on the selected posts?';
				}
				
				if (!confirm(confirmMessage)) {
					return;
				}
				
				HybridAdminNews.performBulkAction(bulkAction, selectedPosts);
			});
			
			// Select all checkbox
			$(document).on('change', '#cb-select-all-1, #cb-select-all-2', function() {
				const isChecked = $(this).prop('checked');
				$('input[name="post[]"]').prop('checked', isChecked);
			});
		},

		performBulkAction: function(action, postIds) {
			const $form = $('#posts-filter');
			const $bulkBtn = $form.find('.button.action');
			
			$bulkBtn.prop('disabled', true).text('Processing...');
			
			$.ajax({
				url: ajaxurl,
				type: 'POST',
				data: {
					action: 'hybrid_admin_bulk_action',
					bulk_action: action,
					post_ids: postIds,
					nonce: hybrid_admin_ajax.nonce
				},
				success: function(response) {
					if (response.success) {
						HybridAdminNews.showNotice(response.data.message, 'success');
						// Reload page to reflect changes
						setTimeout(() => {
							window.location.reload();
						}, 1500);
					} else {
						HybridAdminNews.showNotice(response.data.message || 'Bulk action failed', 'error');
					}
				},
				error: function() {
					HybridAdminNews.showNotice('Network error occurred', 'error');
				},
				complete: function() {
					$bulkBtn.prop('disabled', false).text('Apply');
				}
			});
		},

		initHighlightManagement: function() {
			// Save highlight
			$(document).on('submit', '.highlight-form', function(e) {
				e.preventDefault();
				
				const $form = $(this);
				const formData = $form.serialize();
				const $submitBtn = $form.find('button[type="submit"]');
				
				$submitBtn.prop('disabled', true).text('Saving...');
				
				$.ajax({
					url: ajaxurl,
					type: 'POST',
					data: formData + '&action=hybrid_admin_save_highlight&nonce=' + hybrid_admin_ajax.nonce,
					success: function(response) {
						if (response.success) {
							HybridAdminNews.showNotice('Highlight saved successfully', 'success');
							// Reset form if it's a new highlight
							if (!$form.find('input[name="highlight_id"]').val()) {
								$form[0].reset();
							}
						} else {
							HybridAdminNews.showNotice(response.data.message || 'Failed to save highlight', 'error');
						}
					},
					error: function() {
						HybridAdminNews.showNotice('Network error occurred', 'error');
					},
					complete: function() {
						$submitBtn.prop('disabled', false).text('Save Highlight');
					}
				});
			});
			
			// Delete highlight
			$(document).on('click', '.delete-highlight-btn', function(e) {
				e.preventDefault();
				
				if (!confirm('Are you sure you want to delete this highlight?')) {
					return;
				}
				
				const $btn = $(this);
				const highlightId = $btn.data('highlight-id');
				const $row = $btn.closest('tr');
				
				$btn.prop('disabled', true).text('Deleting...');
				
				$.ajax({
					url: ajaxurl,
					type: 'POST',
					data: {
						action: 'hybrid_admin_delete_highlight',
						highlight_id: highlightId,
						nonce: hybrid_admin_ajax.nonce
					},
					success: function(response) {
						if (response.success) {
							$row.fadeOut(400, function() {
								$(this).remove();
							});
							HybridAdminNews.showNotice('Highlight deleted successfully', 'success');
						} else {
							HybridAdminNews.showNotice(response.data.message || 'Failed to delete highlight', 'error');
							$btn.prop('disabled', false).text('Delete');
						}
					},
					error: function() {
						HybridAdminNews.showNotice('Network error occurred', 'error');
						$btn.prop('disabled', false).text('Delete');
					}
				});
			});
		},

		initCalendarAdmin: function() {
			// Load categories for calendar
			$(document).on('click', '.load-categories-btn', function(e) {
				e.preventDefault();
				
				const $btn = $(this);
				const $container = $btn.siblings('.categories-container');
				
				$btn.prop('disabled', true).text('Loading...');
				
				$.ajax({
					url: ajaxurl,
					type: 'POST',
					data: {
						action: 'hybrid_get_categories',
						nonce: hybrid_admin_ajax.nonce
					},
					success: function(response) {
						if (response.success) {
							let html = '<h4>Available Categories:</h4><ul>';
							response.data.forEach(function(category) {
								html += '<li style="color: ' + category.color + '">' + category.name + '</li>';
							});
							html += '</ul>';
							$container.html(html);
						} else {
							$container.html('<p>Failed to load categories</p>');
						}
					},
					error: function() {
						$container.html('<p>Network error occurred</p>');
					},
					complete: function() {
						$btn.prop('disabled', false).text('Load Categories');
					}
				});
			});
			
			// Load news by date
			$(document).on('submit', '.date-filter-form', function(e) {
				e.preventDefault();
				
				const $form = $(this);
				const date = $form.find('input[name="filter_date"]').val();
				const categoryId = $form.find('select[name="category_id"]').val();
				const $container = $form.siblings('.news-results');
				
				if (!date) {
					alert('Please select a date');
					return;
				}
				
				$container.html('<p>Loading...</p>');
				
				$.ajax({
					url: ajaxurl,
					type: 'POST',
					data: {
						action: 'hybrid_get_news_by_date',
						date: date,
						category_id: categoryId,
						exclude_breaking: false,
						nonce: hybrid_admin_ajax.nonce
					},
					success: function(response) {
						if (response.success && response.data.length > 0) {
							let html = '<h4>News for ' + date + ':</h4><ul>';
							response.data.forEach(function(post) {
								html += '<li>';
								html += '<strong>' + post.title + '</strong><br>';
								html += '<small>Category: ' + (post.category_name || 'None') + ' | Views: ' + post.view_count + '</small>';
								html += '</li>';
							});
							html += '</ul>';
							$container.html(html);
						} else {
							$container.html('<p>No news found for the selected date.</p>');
						}
					},
					error: function() {
						$container.html('<p>Network error occurred</p>');
					}
				});
			});
		},

		showNotice: function(message, type) {
			const $notice = $('<div class="notice notice-' + type + ' is-dismissible"><p>' + message + '</p></div>');
			$('.wrap h1').after($notice);
			
			// Auto-dismiss after 5 seconds
			setTimeout(function() {
				$notice.fadeOut(400, function() {
					$(this).remove();
				});
			}, 5000);
		},

		updatePostCount: function() {
			const $countSpan = $('.subsubsub .count');
			if ($countSpan.length > 0) {
				const currentCount = parseInt($countSpan.text().replace(/[()]/g, ''));
				if (currentCount > 0) {
					$countSpan.text('(' + (currentCount - 1) + ')');
				}
			}
		},

		bindEvents: function() {
			// Initialize tooltips if available
			if (typeof jQuery.fn.tooltip !== 'undefined') {
				$('[data-tooltip]').tooltip();
			}
			
			// Handle dismissible notices
			$(document).on('click', '.notice-dismiss', function() {
				$(this).closest('.notice').fadeOut();
			});
			
			// Auto-save form data to localStorage
			$(document).on('input change', '.auto-save-form input, .auto-save-form textarea, .auto-save-form select', function() {
				const $form = $(this).closest('.auto-save-form');
				const formId = $form.attr('id') || 'default-form';
				const formData = $form.serialize();
				localStorage.setItem('hybrid_news_' + formId, formData);
			});
			
			// Restore form data from localStorage
			$('.auto-save-form').each(function() {
				const $form = $(this);
				const formId = $form.attr('id') || 'default-form';
				const savedData = localStorage.getItem('hybrid_news_' + formId);
				
				if (savedData) {
					const params = new URLSearchParams(savedData);
					params.forEach(function(value, key) {
						const $field = $form.find('[name="' + key + '"]');
						if ($field.is(':checkbox') || $field.is(':radio')) {
							$field.filter('[value="' + value + '"]').prop('checked', true);
						} else {
							$field.val(value);
						}
					});
				}
			});
		}
	};

	// Initialize when document is ready
	$(document).ready(function() {
		HybridAdminNews.init();
	});

	// Expose to global scope
	window.HybridAdminNews = HybridAdminNews;

})( jQuery );
