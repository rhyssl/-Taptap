// Like functionality
document.addEventListener('DOMContentLoaded', function() {
    // Handle like button clicks
    document.querySelectorAll('.like-btn').forEach(button => {
        button.addEventListener('click', async function() {
            const postId = this.dataset.postId;
            const likeCountSpan = this.querySelector('.like-count');
            const heartIcon = this.querySelector('.fa-heart');
            
            try {
                const response = await fetch(`/TapTap/public/posts/like/${postId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                
                const data = await response.json();
                
                if (data.success) {
                    let currentCount = parseInt(likeCountSpan.textContent);
                    
                    if (data.action === 'liked') {
                        likeCountSpan.textContent = currentCount + 1;
                        heartIcon.classList.add('text-danger');
                        heartIcon.classList.remove('text-muted');
                        
                        // Add animation
                        heartIcon.style.animation = 'heartbeat 0.3s ease-in-out';
                        setTimeout(() => {
                            heartIcon.style.animation = '';
                        }, 300);
                    } else if (data.action === 'unliked') {
                        likeCountSpan.textContent = currentCount - 1;
                        heartIcon.classList.remove('text-danger');
                        heartIcon.classList.add('text-muted');
                    }
                }
            } catch (error) {
                console.error('Error:', error);
            }
        });
    });
    
    // Handle comment form submissions
    document.querySelectorAll('.comment-form').forEach(form => {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const postId = this.dataset.postId;
            const content = this.querySelector('input[name="content"]').value;
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            if (!content.trim()) {
                alert('Please enter a comment');
                return;
            }
            
            // Show loading state
            submitBtn.innerHTML = '<span class="loading-spinner"></span> Posting...';
            submitBtn.disabled = true;
            
            try {
                const response = await fetch(`/TapTap/public/comments/create/${postId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `content=${encodeURIComponent(content)}`
                });
                
                if (response.ok) {
                    // Clear input
                    this.querySelector('input[name="content"]').value = '';
                    // Reload comments
                    loadComments(postId);
                    
                    // Update comment count
                    const commentCountSpan = document.querySelector(`[data-post-id="${postId}"] .comment-count`);
                    if (commentCountSpan) {
                        let currentCount = parseInt(commentCountSpan.textContent);
                        commentCountSpan.textContent = currentCount + 1;
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Failed to post comment');
            } finally {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        });
    });
    
    // Handle load more posts
    let currentPage = 2;
    const loadMoreBtn = document.querySelector('.load-more');
    
    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', async function() {
            const loadingText = this.innerHTML;
            this.innerHTML = '<span class="loading-spinner"></span> Loading...';
            this.disabled = true;
            
            try {
                const response = await fetch(`/TapTap/public/posts?page=${currentPage}`);
                const html = await response.text();
                
                // Extract new posts from HTML
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = html;
                const newPosts = tempDiv.querySelectorAll('.card[data-post-id]');
                
                if (newPosts.length > 0) {
                    // Append new posts
                    newPosts.forEach(post => {
                        document.querySelector('.load-more').before(post);
                    });
                    currentPage++;
                } else {
                    // No more posts
                    this.textContent = 'No more posts';
                    this.disabled = true;
                }
            } catch (error) {
                console.error('Error:', error);
            } finally {
                this.innerHTML = loadingText;
                this.disabled = false;
            }
        });
    }
});

// Function to load comments
async function loadComments(postId) {
    try {
        const response = await fetch(`/TapTap/public/comments/${postId}`);
        const data = await response.json();
        
        const commentsList = document.getElementById(`comments-list-${postId}`);
        
        if (data.comments && data.comments.length > 0) {
            commentsList.innerHTML = data.comments.map(comment => `
                <div class="comment-item mb-2 p-2 bg-white rounded" data-comment-id="${comment.id}">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <strong>${escapeHtml(comment.full_name)}</strong>
                            <small class="text-muted ms-2">${new Date(comment.created_at).toLocaleString()}</small>
                            <p class="mb-0 mt-1">${escapeHtml(comment.content)}</p>
                        </div>
                        ${comment.user_id == window.userId ? `
                            <div>
                                <button class="btn btn-sm btn-link text-danger delete-comment" data-comment-id="${comment.id}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        ` : ''}
                    </div>
                </div>
            `).join('');
            
            // Add delete comment handlers
            document.querySelectorAll('.delete-comment').forEach(btn => {
                btn.addEventListener('click', async function() {
                    const commentId = this.dataset.commentId;
                    if (confirm('Are you sure you want to delete this comment?')) {
                        try {
                            const response = await fetch(`/TapTap/public/comments/delete/${commentId}`, {
                                method: 'POST'
                            });
                            
                            if (response.ok) {
                                // Remove comment from DOM
                                document.querySelector(`[data-comment-id="${commentId}"]`).remove();
                                
                                // Update comment count
                                const commentCountSpan = document.querySelector(`[data-post-id="${postId}"] .comment-count`);
                                if (commentCountSpan) {
                                    let currentCount = parseInt(commentCountSpan.textContent);
                                    commentCountSpan.textContent = currentCount - 1;
                                }
                            }
                        } catch (error) {
                            console.error('Error:', error);
                            alert('Failed to delete comment');
                        }
                    }
                });
            });
        } else {
            commentsList.innerHTML = '<p class="text-muted text-center">No comments yet. Be the first to comment!</p>';
        }
    } catch (error) {
        console.error('Error loading comments:', error);
    }
}

// Helper function to escape HTML
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Auto-dismiss alerts
setTimeout(() => {
    document.querySelectorAll('.alert').forEach(alert => {
        const bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
    });
}, 5000);

// Image preview before upload
document.querySelectorAll('input[type="file"]').forEach(input => {
    input.addEventListener('change', function(e) {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                // Create preview if preview container exists
                const previewContainer = document.getElementById('image-preview');
                if (previewContainer) {
                    previewContainer.innerHTML = `<img src="${e.target.result}" class="img-fluid rounded mt-2" style="max-height: 200px;">`;
                }
            };
            reader.readAsDataURL(this.files[0]);
        }
    });
});