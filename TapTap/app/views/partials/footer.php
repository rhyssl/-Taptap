</main>

<footer class="bg-dark text-white mt-5 py-4">
    <div class="container text-center">
        <p class="mb-0">&copy; <?php echo date('Y'); ?> TapTap Social Network. All rights reserved.</p>
        <small class="text-muted">Connect, Share, and Discover</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const BASE_URL = '<?php echo BASE_URL; ?>';

    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(alert => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);

    // Like functionality
    document.querySelectorAll('.like-btn').forEach(button => {
        button.addEventListener('click', async function() {
            const postId = this.dataset.postId;
            const likeCountSpan = this.querySelector('.like-count');
            const heartIcon = this.querySelector('.fa-heart');

            try {
                const response = await fetch(`${BASE_URL}/index.php?url=posts/like/${postId}`, {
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
                        heartIcon.style.animation = 'heartbeat 0.3s ease-in-out';
                        setTimeout(() => heartIcon.style.animation = '', 300);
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

    // Comment toggle
    document.querySelectorAll('.comment-toggle').forEach(button => {
        button.addEventListener('click', function() {
            const postId = this.dataset.postId;
            const commentsSection = document.getElementById(`comments-${postId}`);
            if (commentsSection.style.display === 'none' || !commentsSection.style.display) {
                commentsSection.style.display = 'block';
                loadComments(postId);
            } else {
                commentsSection.style.display = 'none';
            }
        });
    });

    async function loadComments(postId) {
        try {
            const response = await fetch(`${BASE_URL}/index.php?url=comments/load/${postId}`);
            const data = await response.json();
            const commentsList = document.getElementById(`comments-list-${postId}`);

            if (data.success && data.comments && data.comments.length > 0) {
                commentsList.innerHTML = data.comments.map(comment => `
                    <div class="comment-item mb-2 p-2 bg-white rounded" data-comment-id="${comment.id}">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center mb-1">
                                    <img src="${BASE_URL}/assets/uploads/profiles/${comment.profile_image || 'default-avatar.png'}"
                                         class="rounded-circle me-2" width="25" height="25" style="object-fit: cover;">
                                    <strong class="me-2">${escapeHtml(comment.full_name)}</strong>
                                    <small class="text-muted">@${escapeHtml(comment.username)}</small>
                                    <small class="text-muted ms-2">${new Date(comment.created_at).toLocaleString()}</small>
                                </div>
                                <p class="mb-0">${escapeHtml(comment.content)}</p>
                            </div>
                            ${comment.user_id == <?php echo $_SESSION['user_id'] ?? 0; ?> ? `
                                <div>
                                    <a href="${BASE_URL}/index.php?url=comments/edit/${comment.id}" class="btn btn-sm btn-link text-warning" title="Edit comment">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button class="btn btn-sm btn-link text-danger delete-comment" data-comment-id="${comment.id}" data-post-id="${postId}" title="Delete comment">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            ` : ''}
                        </div>
                    </div>
                `).join('');

                document.querySelectorAll('.delete-comment').forEach(btn => {
                    btn.addEventListener('click', handleDeleteComment);
                });
            } else {
                commentsList.innerHTML = '<p class="text-muted text-center">No comments yet. Be the first to comment!</p>';
            }
        } catch (error) {
            console.error('Error loading comments:', error);
        }
    }

    async function handleDeleteComment(e) {
        const button = e.currentTarget;
        const commentId = button.dataset.commentId;
        const postId = button.dataset.postId;
        if (confirm('Are you sure you want to delete this comment?')) {
            try {
                const response = await fetch(`${BASE_URL}/index.php?url=comments/delete/${commentId}`, { method: 'POST' });
                if (response.ok) {
                    button.closest('.comment-item').remove();
                    const commentCountSpan = document.querySelector(`[data-post-id="${postId}"] .comment-count`);
                    if (commentCountSpan) {
                        let currentCount = parseInt(commentCountSpan.textContent);
                        commentCountSpan.textContent = currentCount - 1;
                    }
                    const commentsList = document.getElementById(`comments-list-${postId}`);
                    if (commentsList.children.length === 0) {
                        commentsList.innerHTML = '<p class="text-muted text-center">No comments yet. Be the first to comment!</p>';
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Failed to delete comment');
            }
        }
    }

    // Comment form submission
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
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Posting...';
            submitBtn.disabled = true;
            try {
                const response = await fetch(`${BASE_URL}/index.php?url=comments/create/${postId}`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `content=${encodeURIComponent(content)}`
                });
                if (response.ok) {
                    this.querySelector('input[name="content"]').value = '';
                    await loadComments(postId);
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

    // Image preview
    document.querySelectorAll('input[type="file"]').forEach(input => {
        input.addEventListener('change', function(e) {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const previewContainer = document.getElementById('image-preview');
                    if (previewContainer) {
                        previewContainer.innerHTML = `<img src="${e.target.result}" class="img-fluid rounded mt-2" style="max-height: 200px;">`;
                    }
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    });

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
</script>
</body>
</html>