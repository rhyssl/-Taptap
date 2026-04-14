<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/bootstrap.php';

$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';
$parts = explode('/', $url);
$controller = $parts[0] ?: 'auth';
$action = $parts[1] ?? 'index';
$id = $parts[2] ?? null;

try {
    switch ($controller) {
        case 'auth':
            require_once ROOT_PATH . '/app/controllers/AuthController.php';
            $ctrl = new AuthController();
            if ($action === 'login') $ctrl->login();
            elseif ($action === 'register') $ctrl->register();
            elseif ($action === 'logout') $ctrl->logout();
            else $ctrl->login();
            break;

        case 'posts':
            if (!isset($_SESSION['user_id'])) {
                header('Location: http://localhost/TapTap/public/index.php?url=auth/login');
                exit();
            }
            require_once ROOT_PATH . '/app/controllers/PostController.php';
            $ctrl = new PostController();
            if ($action === 'create') $ctrl->create();
            elseif ($action === 'edit' && $id) $ctrl->edit($id);
            elseif ($action === 'delete' && $id) $ctrl->delete($id);
            elseif ($action === 'like' && $id) $ctrl->like($id);
            else $ctrl->index();
            break;

        case 'profile':
            if (!isset($_SESSION['user_id'])) {
                header('Location: http://localhost/TapTap/public/index.php?url=auth/login');
                exit();
            }
            require_once ROOT_PATH . '/app/controllers/ProfileController.php';
            $ctrl = new ProfileController();
            if ($action === 'edit') $ctrl->edit();
            else $ctrl->index($action !== 'index' ? $action : null);
            break;

        case 'comments':
            // Load comments AJAX
            if ($action === 'load' && $id) {
                require_once ROOT_PATH . '/app/models/Comment.php';
                $commentModel = new Comment();
                $comments = $commentModel->findByPost($id);
                header('Content-Type: application/json');
                echo json_encode(['success' => true, 'comments' => $comments]);
                exit();
            }
            // Edit comment (must be before auth check)
            if ($action === 'edit' && $id) {
                require_once ROOT_PATH . '/app/controllers/CommentController.php';
                $ctrl = new CommentController();
                $ctrl->edit($id);
                break;
            }
            // Other actions require login
            if (!isset($_SESSION['user_id'])) {
                header('Location: http://localhost/TapTap/public/index.php?url=auth/login');
                exit();
            }
            require_once ROOT_PATH . '/app/controllers/CommentController.php';
            $ctrl = new CommentController();
            if ($action === 'create' && $id) $ctrl->create($id);
            elseif ($action === 'delete' && $id) $ctrl->delete($id);
            else header('Location: http://localhost/TapTap/public/index.php?url=posts');
            break;

        case 'search':
            if (!isset($_SESSION['user_id'])) {
                header('Location: http://localhost/TapTap/public/index.php?url=auth/login');
                exit();
            }
            require_once ROOT_PATH . '/app/controllers/SearchController.php';
            $ctrl = new SearchController();
            $ctrl->index();
            break;

        default:
            if (!isset($_SESSION['user_id'])) {
                header('Location: http://localhost/TapTap/public/index.php?url=auth/login');
                exit();
            }
            require_once ROOT_PATH . '/app/controllers/ProfileController.php';
            $ctrl = new ProfileController();
            $ctrl->index($controller);
    }
} catch (Exception $e) {
    error_log($e->getMessage());
    $_SESSION['error'] = 'System error: ' . $e->getMessage();
    header('Location: http://localhost/TapTap/public/index.php?url=auth/login');
    exit();
}