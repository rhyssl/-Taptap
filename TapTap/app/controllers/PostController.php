<?php
require_once ROOT_PATH . '/app/models/Post.php';
require_once ROOT_PATH . '/app/models/Like.php';

class PostController {
    private $postModel;
    private $likeModel;

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: http://localhost/TapTap/public/index.php?url=auth/login');
            exit();
        }
        $this->postModel = new Post();
        $this->likeModel = new Like();
    }

    public function index() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $offset = ($page - 1) * 20;
        $posts = $this->postModel->findAll($offset, 20);

        $userId = $_SESSION['user_id'];
        foreach ($posts as &$post) {
            $post['has_liked'] = $this->likeModel->hasLiked($post['id'], $userId);
        }

        require_once ROOT_PATH . '/app/views/posts/index.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // CSRF token check
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['post_token'] ?? '')) {
                $_SESSION['error'] = 'Invalid submission. Please try again.';
                header('Location: http://localhost/TapTap/public/index.php?url=posts');
                exit();
            }
            unset($_SESSION['post_token']);

            $content = trim($_POST['content'] ?? '');
            $image = null;
            $errors = [];

            if (empty($content)) {
                $errors[] = 'Post content is required';
            }

            // Image upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                if (!in_array($_FILES['image']['type'], $allowed)) {
                    $errors[] = 'Only JPG, PNG, GIF, WEBP allowed';
                }
                if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
                    $errors[] = 'Image must be < 5MB';
                }
                if (empty($errors)) {
                    $upload_dir = ROOT_PATH . '/public/assets/uploads/posts/';
                    if (!file_exists($upload_dir)) mkdir($upload_dir, 0777, true);
                    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                    $filename = uniqid() . '.' . $ext;
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $filename)) {
                        $image = 'assets/uploads/posts/' . $filename;
                    } else {
                        $errors[] = 'Failed to upload image';
                    }
                }
            }

            if (empty($errors)) {
                if ($this->postModel->create($_SESSION['user_id'], $content, $image)) {
                    $_SESSION['success'] = 'Post created successfully!';
                    header('Location: http://localhost/TapTap/public/index.php?url=posts');
                    exit();
                } else {
                    $errors[] = 'Failed to create post';
                }
            }

            $_SESSION['post_errors'] = $errors;
            header('Location: http://localhost/TapTap/public/index.php?url=posts/create');
            exit();
        }

        // Generate token for the form
        $_SESSION['post_token'] = bin2hex(random_bytes(32));
        require_once ROOT_PATH . '/app/views/posts/create.php';
    }

    public function edit($id) {
        $post = $this->postModel->findById($id);
        if (!$post) {
            $_SESSION['error'] = 'Post not found';
            header('Location: http://localhost/TapTap/public/index.php?url=posts');
            exit();
        }
        if ($post['user_id'] != $_SESSION['user_id']) {
            $_SESSION['error'] = 'You can only edit your own posts';
            header('Location: http://localhost/TapTap/public/index.php?url=posts');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $content = trim($_POST['content'] ?? '');
            $image = $post['image'];
            $errors = [];

            if (empty($content)) $errors[] = 'Post content is required';

            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                if (!in_array($_FILES['image']['type'], $allowed)) $errors[] = 'Invalid image type';
                if ($_FILES['image']['size'] > 5 * 1024 * 1024) $errors[] = 'Image too large';
                if (empty($errors)) {
                    $upload_dir = ROOT_PATH . '/public/assets/uploads/posts/';
                    if (!file_exists($upload_dir)) mkdir($upload_dir, 0777, true);
                    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                    $filename = uniqid() . '.' . $ext;
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $filename)) {
                        if ($image && file_exists(ROOT_PATH . '/public/' . $image)) unlink(ROOT_PATH . '/public/' . $image);
                        $image = 'assets/uploads/posts/' . $filename;
                    } else {
                        $errors[] = 'Failed to upload image';
                    }
                }
            }

            if (isset($_POST['remove_image']) && $_POST['remove_image'] == '1') {
                if ($image && file_exists(ROOT_PATH . '/public/' . $image)) unlink(ROOT_PATH . '/public/' . $image);
                $image = null;
            }

            if (empty($errors)) {
                if ($this->postModel->update($id, $content, $image)) {
                    $_SESSION['success'] = 'Post updated!';
                    header('Location: http://localhost/TapTap/public/index.php?url=posts');
                    exit();
                } else {
                    $errors[] = 'Failed to update post';
                }
            }

            $_SESSION['post_errors'] = $errors;
            header('Location: http://localhost/TapTap/public/index.php?url=posts/edit/' . $id);
            exit();
        }

        require_once ROOT_PATH . '/app/views/posts/edit.php';
    }

    public function delete($id) {
        $post = $this->postModel->findById($id);
        if (!$post || $post['user_id'] != $_SESSION['user_id']) {
            $_SESSION['error'] = 'Unauthorized';
            header('Location: http://localhost/TapTap/public/index.php?url=posts');
            exit();
        }
        if ($this->postModel->delete($id)) {
            $_SESSION['success'] = 'Post deleted';
        } else {
            $_SESSION['error'] = 'Failed to delete';
        }
        header('Location: http://localhost/TapTap/public/index.php?url=posts');
        exit();
    }

    public function like($id) {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'error' => 'Invalid method']);
            exit();
        }
        $result = $this->likeModel->toggle($id, $_SESSION['user_id']);
        echo json_encode(['success' => true, 'action' => $result]);
        exit();
    }
}