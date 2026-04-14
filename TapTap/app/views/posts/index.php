<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card bg-dark text-white mb-4">
            <div class="card-body">
                <a href="<?php echo url('posts/create'); ?>" class="btn btn-warning w-100">
                    <i class="fas fa-pen"></i> What's on your mind?
                </a>
            </div>
        </div>

        <?php if (empty($posts)): ?>
            <div class="text-center text-muted py-5">
                <i class="fas fa-newspaper fa-3x mb-3"></i>
                <h4>No posts yet</h4>
                <p>Be the first to create a post!</p>
            </div>
        <?php endif; ?>

        <?php foreach ($posts as $post): ?>
            <div class="card mb-4 shadow-sm" data-post-id="<?php echo $post['id']; ?>">
                <div class="card-body">
                    <div class="d-flex mb-3">
                        <img src="<?php echo BASE_URL; ?>/assets/uploads/profiles/<?php echo htmlspecialchars($post['profile_image'] ?: 'default-avatar.png'); ?>" 
                             class="rounded-circle me-3" width="50" height="50" style="object-fit: cover;">
                        <div>
                            <h6 class="mb-0">
                                <a href="<?php echo url('profile/' . $post['username']); ?>" class="text-decoration-none text-dark fw-bold">
                                    <?php echo htmlspecialchars($post['full_name']); ?>
                                </a>
                            </h6>
                            <small class="text-muted">@<?php echo htmlspecialchars($post['username']); ?> • <?php echo date('M d, Y H:i', strtotime($post['created_at'])); ?></small>
                        </div>

                        <?php if ($post['user_id'] == $_SESSION['user_id']): ?>
                            <div class="ms-auto dropdown">
                                <button class="btn btn-sm btn-link text-dark" data-bs-toggle="dropdown">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="<?php echo url('posts/edit/' . $post['id']); ?>"><i class="fas fa-edit"></i> Edit</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item text-danger" href="<?php echo url('posts/delete/' . $post['id']); ?>" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i> Delete</a></li>
                                </ul>
                            </div>
                        <?php endif; ?>
                    </div>

                    <p class="card-text"><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>

                    <?php if ($post['image']): ?>
                        <img src="<?php echo BASE_URL; ?>/<?php echo htmlspecialchars($post['image']); ?>" 
                             class="img-fluid rounded mb-3" alt="Post image">
                    <?php endif; ?>

                    <div class="d-flex gap-3 mt-3">
                        <button class="btn btn-sm btn-outline-danger like-btn" data-post-id="<?php echo $post['id']; ?>">
                            <i class="fas fa-heart <?php echo $post['has_liked'] ? 'text-danger' : 'text-muted'; ?>"></i>
                            <span class="like-count"><?php echo $post['like_count']; ?></span>
                        </button>
                        <button class="btn btn-sm btn-outline-primary comment-toggle" data-post-id="<?php echo $post['id']; ?>">
                            <i class="fas fa-comment"></i> <span class="comment-count"><?php echo $post['comment_count']; ?></span>
                        </button>
                    </div>
                </div>

                <div class="comments-section" id="comments-<?php echo $post['id']; ?>" style="display: none;">
                    <div class="card-footer bg-light">
                        <div class="comments-list" id="comments-list-<?php echo $post['id']; ?>">
                            <!-- Comments will be loaded here -->
                        </div>

                        <form class="mt-3 comment-form" data-post-id="<?php echo $post['id']; ?>">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Write a comment..." name="content" required>
                                <button class="btn btn-warning" type="submit">Post</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>