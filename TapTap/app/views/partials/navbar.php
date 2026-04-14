<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">
        <a class="navbar-brand text-warning fw-bold" href="<?php echo url('posts'); ?>">
            <i class="fas fa-hashtag"></i> TapTap
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <form class="d-flex mx-auto" action="<?php echo url('search'); ?>" method="GET" style="width: 300px;">
                <input class="form-control me-2" type="search" name="q" placeholder="Search users or posts..." aria-label="Search">
                <button class="btn btn-outline-warning" type="submit"><i class="fas fa-search"></i></button>
            </form>
            
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo url('posts'); ?>">
                        <i class="fas fa-home"></i> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo url('posts/create'); ?>">
                        <i class="fas fa-plus-circle"></i> Create
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo url('profile'); ?>">
                        <i class="fas fa-user-circle"></i> Profile
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-warning" href="<?php echo url('auth/logout'); ?>">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>