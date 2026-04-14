<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow mb-4">
            <div class="card-body text-center">
                <img src="<?php echo BASE_URL; ?>/assets/uploads/profiles/<?php echo htmlspecialchars($user['profile_image'] ?: 'default-avatar.png'); ?>" 
                     class="rounded-circle mb-3" width="150" height="150" style="object-fit: cover;">
                <h3><?php echo htmlspecialchars($user['full_name']); ?></h3>
                <p class="text-muted">@<?php echo htmlspecialchars($user['username']); ?></p>
                
                <?php if ($user['bio']): ?>
                    <p><?php echo nl2br(htmlspecialchars($user['bio'])); ?></p>
                <?php else: ?>
                    <p class="text-muted">No bio yet.</p>
                <?php endif; ?>
                
                <?php if ($user['id'] == $_SESSION['user_id']): ?>
                    <a href="<?php echo url('profile/edit'); ?>" class="btn btn-outline-warning w-100">
                        <i class="fas fa-edit"></i> Edit Profile
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0"><i class="fas fa-newspaper text-warning"></i> Posts</h5>
            </div>
            <div class="card-body">
                <?php if (empty($posts)): ?>
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-newspaper fa-3x mb-3"></i>
                        <p>No posts yet.</p>
                    </div>
                <?php endif; ?>
                
                <?php foreach ($posts as $post): ?>
                    <div class="card mb-3">
                        <div class="card-body">
                            <p class="card-text"><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>
                            <small class="text-muted"><?php echo date('M d, Y H:i', strtotime($post['created_at'])); ?></small>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>