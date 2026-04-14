<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h4 class="mb-0"><i class="fas fa-user-edit text-warning"></i> Edit Profile</h4>
            </div>
            <div class="card-body">
                <?php if (isset($_SESSION['profile_errors'])): ?>
                    <div class="alert alert-danger">
                        <?php foreach ($_SESSION['profile_errors'] as $error): ?>
                            <div><?php echo htmlspecialchars($error); ?></div>
                        <?php endforeach; ?>
                        <?php unset($_SESSION['profile_errors']); ?>
                    </div>
                <?php endif; ?>
                
                <form action="<?php echo url('profile/edit'); ?>" method="POST" enctype="multipart/form-data">
                    <div class="mb-3 text-center">
                        <img src="<?php echo BASE_URL; ?>/assets/uploads/profiles/<?php echo htmlspecialchars($user['profile_image'] ?: 'default-avatar.png'); ?>" 
                             class="rounded-circle mb-2" width="100" height="100" style="object-fit: cover;">
                        <br>
                        <small class="text-muted">Current profile picture</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="profile_image" class="form-label">Change Profile Picture</label>
                        <input type="file" class="form-control" id="profile_image" name="profile_image" accept="image/*">
                        <small class="text-muted">Max size: 5MB. Supported: JPG, PNG, GIF, WEBP</small>
                        <div id="image-preview"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="full_name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="full_name" name="full_name" 
                               value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="bio" class="form-label">Bio</label>
                        <textarea class="form-control" id="bio" name="bio" rows="4"><?php echo htmlspecialchars($user['bio']); ?></textarea>
                        <small class="text-muted">Tell us a little about yourself</small>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save"></i> Update Profile
                        </button>
                        <a href="<?php echo url('profile'); ?>" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>