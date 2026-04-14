<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="row justify-content-center mt-5">
    <div class="col-md-6 col-lg-4">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-dark text-warning text-center py-4">
                <h2 class="mb-0"><i class="fas fa-hashtag"></i> TapTap</h2>
                <p class="mb-0 mt-2 text-white-50">Create your account</p>
            </div>
            <div class="card-body p-4">
                <?php if (isset($_SESSION['register_errors'])): ?>
                    <div class="alert alert-danger">
                        <?php foreach ($_SESSION['register_errors'] as $error): ?>
                            <div><?php echo htmlspecialchars($error); ?></div>
                        <?php endforeach; ?>
                        <?php unset($_SESSION['register_errors']); ?>
                    </div>
                <?php endif; ?>
                
                <?php 
                    $data = isset($_SESSION['register_data']) ? $_SESSION['register_data'] : ['username' => '', 'email' => '', 'full_name' => ''];
                    unset($_SESSION['register_data']);
                ?>
                
                <form action="<?php echo url('auth/register'); ?>" method="POST">
                    <div class="mb-3">
                        <label for="full_name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="full_name" name="full_name" value="<?php echo htmlspecialchars($data['full_name']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($data['username']); ?>" required>
                        <small class="text-muted">At least 3 characters</small>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($data['email']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                        <small class="text-muted">At least 6 characters</small>
                    </div>
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 py-2">
                        <i class="fas fa-user-plus"></i> Register
                    </button>
                </form>
                
                <hr class="my-4">
                
                <div class="text-center">
                    <p class="mb-0">Already have an account? <a href="<?php echo url('auth/login'); ?>" class="text-warning text-decoration-none">Login here</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>