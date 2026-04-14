<?php
require_once ROOT_PATH . '/app/models/Comment.php';
require_once ROOT_PATH . '/app/models/Post.php';

class CommentController {
    private $commentModel;
    private $postModel;

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: http://localhost/TapTap/public/index.php?url=auth/login');
            exit();
        }
        $this->commentModel = new Comment();
        $this->postModel = new Post();
    }

    public function create($post_id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $content = trim($_POST['content'] ?? '');

            if (empty($content)) {
                $_SESSION['comment_error'] = 'Comment cannot be empty';
                header('Location: http://localhost/TapTap/public/index.php?url=posts');
                exit();
            }

            $post = $this->postModel->findById($post_id);
            if (!$post) {
                $_SESSION['error'] = 'Post not found';
                header('Location: http://localhost/TapTap/public/index.php?url=posts');
                exit();
            }

            if ($this->commentModel->create($post_id, $_SESSION['user_id'], $content)) {
                $_SESSION['success'] = 'Comment added!';
            } else {
                $_SESSION['error'] = 'Failed to add comment';
            }

            header('Location: http://localhost/TapTap/public/index.php?url=posts');
            exit();
        }
    }

    public function edit($id) {
        $comment = $this->commentModel->findById($id);
        if (!$comment) {
            $_SESSION['error'] = 'Comment not found';
            header('Location: http://localhost/TapTap/public/index.php?url=posts');
            exit();
        }

        if ($comment['user_id'] != $_SESSION['user_id']) {
            $_SESSION['error'] = 'You can only edit your own comments';
            header('Location: http://localhost/TapTap/public/index.php?url=posts');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $content = trim($_POST['content'] ?? '');
            if (empty($content)) {
                $_SESSION['comment_error'] = 'Comment cannot be empty';
                header('Location: http://localhost/TapTap/public/index.php?url=comments/edit/' . $id);
                exit();
            }

            if ($this->commentModel->update($id, $content)) {
                $_SESSION['success'] = 'Comment updated!';
            } else {
                $_SESSION['error'] = 'Failed to update comment';
            }
            header('Location: http://localhost/TapTap/public/index.php?url=posts');
            exit();
        }

        require_once ROOT_PATH . '/app/views/comments/edit.php';
    }

    public function delete($id) {
        $comment = $this->commentModel->findById($id);
        if (!$comment) {
            echo json_encode(['success' => false, 'error' => 'Comment not found']);
            exit();
        }

        if ($comment['user_id'] != $_SESSION['user_id']) {
            echo json_encode(['success' => false, 'error' => 'Unauthorized']);
            exit();
        }

        $result = $this->commentModel->delete($id);
        echo json_encode(['success' => $result]);
        exit();
    }
}