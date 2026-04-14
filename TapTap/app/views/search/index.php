<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card shadow mb-4">
            <div class="card-header bg-dark text-white">
                <h4 class="mb-0"><i class="fas fa-search text-warning"></i> Search Results for "<?php echo htmlspecialchars($keyword); ?>"</h4>
            </div>
            <div class="card-body">
                <?php if (empty($users) && empty($posts)): ?>
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-search fa-3x mb-3"></i>
                        <h5>No results found</h5>
                        <p>Try searching with different keywords</p>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($users)): ?>
                    <h5 class="mb-3"><i class="fas fa-users text-warning"></i> Users (<?php echo count($users); ?>)</h5>
                    <?php foreach ($users as $user): ?>
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <img src="<?php echo BASE_URL; ?>/assets/uploads/profiles/<?php echo htmlspecialchars($user['profile_image'] ?: 'default-avatar.png'); ?>" 
                                         class="rounded-circle me-3" width="50" height="50" style="object-fit: cover;">
                                    <div>
                                        <h6 class="mb-0">
                                            <a href="<?php echo url('profile/' . $user['username']); ?>" class="text-decoration-none text-dark fw-bold">
                                                <?php echo htmlspecialchars($user['full_name']); ?>
                                            </a>
                                        </h6>
                                        <small class="text-muted">@<?php echo htmlspecialchars($user['username']); ?></small>
                                        <?php if ($user['bio']): ?>
                                            <p class="mb-0 mt-1 small"><?php echo htmlspecialchars(substr($user['bio'], 0, 100)); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                
                <?php if (!empty($posts)): ?>
                    <h5 class="mb-3 mt-4"><i class="fas fa-newspaper text-warning"></i> Posts (<?php echo count($posts); ?>)</h5>
                    <?php foreach ($posts as $post): ?>
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="d-flex mb-2">
                                    <img src="<?php echo BASE_URL; ?>/assets/uploads/profiles/<?php echo htmlspecialchars($post['profile_image'] ?: 'default-avatar.png'); ?>" 
                                         class="rounded-circle me-2" width="40" height="40" style="object-fit: cover;">
                                    <div>
                                        <strong><?php echo htmlspecialchars($post['full_name']); ?></strong>
                                        <small class="text-muted d-block">@<?php echo htmlspecialchars($post['username']); ?></small>
                                    </div>
                                </div>
                                <p class="card-text"><?php echo htmlspecialchars(substr($post['content'], 0, 200)); ?></p>
                                <?php if (strlen($post['content']) > 200): ?>
                                    <small class="text-muted">...</small>
                                <?php endif; ?>
                                <a href="<?php echo url('posts'); ?>" class="btn btn-sm btn-outline-warning mt-2">View Full Post</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>