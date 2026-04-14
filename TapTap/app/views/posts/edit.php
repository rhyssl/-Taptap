<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h4 class="mb-0"><i class="fas fa-edit text-warning"></i> Edit Post</h4>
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

                <form action="<?php echo url('posts/edit/' . $post['id']); ?>" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="content" class="form-label">Post Content</label>
                        <textarea class="form-control" id="content" name="content" rows="5" required><?php echo htmlspecialchars($post['content']); ?></textarea>
                    </div>

                    <?php if ($post['image']): ?>
                        <div class="mb-3">
                            <label class="form-label">Current Image</label>
                            <div>
                                <img src="<?php echo BASE_URL; ?>/<?php echo htmlspecialchars($post['image']); ?>" 
                                     class="img-fluid rounded" style="max-height: 200px;" alt="Current post image">
                                <div class="mt-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remove_image" id="remove_image" value="1">
                                        <label class="form-check-label text-danger" for="remove_image">
                                            <i class="fas fa-trash"></i> Remove this image
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label for="image" class="form-label">Change Image (Optional)</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        <small class="text-muted">Max size: 5MB. Supported: JPG, PNG, GIF, WEBP</small>
                        <div id="image-preview"></div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save"></i> Update Post
                        </button>
                        <a href="<?php echo url('posts'); ?>" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>