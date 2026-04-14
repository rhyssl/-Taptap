<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="row justify-content-center mt-5">
    <div class="col-md-6 col-lg-4">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-dark text-warning text-center py-4">
                <h2 class="mb-0"><i class="fas fa-hashtag"></i> TapTap</h2>
                <p class="mb-0 mt-2 text-white-50">Login to your account</p>
            </div>
            <div class="card-body p-4">
                <?php if (isset($_SESSION['register_success'])): ?>
                    <div class="alert alert-success">
                        <?php 
                            echo htmlspecialchars($_SESSION['register_success']);
                            unset($_SESSION['register_success']);
                        ?>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['login_errors'])): ?>
                    <div class="alert alert-danger">
                        <?php foreach ($_SESSION['login_errors'] as $error): ?>
                            <div><?php echo htmlspecialchars($error); ?></div>
                        <?php endforeach; ?>
                        <?php unset($_SESSION['login_errors']); ?>
                    </div>
                <?php endif; ?>
                
                <form action="<?php echo url('auth/login'); ?>" method="POST">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 py-2">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </button>
                </form>
                
                <hr class="my-4">
                
                <div class="text-center">
                    <p class="mb-0">Don't have an account? <a href="<?php echo url('auth/register'); ?>" class="text-warning text-decoration-none">Register here</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>