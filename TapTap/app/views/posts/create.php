<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h4 class="mb-0"><i class="fas fa-plus-circle text-warning"></i> Create New Post</h4>
            </div>
            <div class="card-body">
                <?php if (isset($_SESSION['post_errors'])): ?>
                    <div class="alert alert-danger">
                        <?php foreach ($_SESSION['post_errors'] as $error): ?>
                            <div><?php echo htmlspecialchars($error); ?></div>
                        <?php endforeach; ?>
                        <?php unset($_SESSION['post_errors']); ?>
                    </div>
                <?php endif; ?>

                <form action="<?php echo url('posts/create'); ?>" method="POST" enctype="multipart/form-data" onsubmit="disableSubmit(this)">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['post_token'] ?? ''; ?>">
                    <div class="mb-3">
                        <label for="content" class="form-label">What's on your mind?</label>
                        <textarea class="form-control" id="content" name="content" rows="5" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Add Image (Optional)</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        <small class="text-muted">Max size: 5MB. Supported: JPG, PNG, GIF, WEBP</small>
                        <div id="image-preview"></div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-warning" id="submitBtn">
                            <i class="fas fa-paper-plane"></i> Publish Post
                        </button>
                        <a href="<?php echo url('posts'); ?>" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function disableSubmit(form) {
    const btn = form.querySelector('#submitBtn');
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Publishing...';
    }
    return true;
}
</script>

<?php include __DIR__ . '/../partials/footer.php'; ?>