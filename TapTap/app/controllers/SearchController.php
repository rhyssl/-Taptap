<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Post.php';

class SearchController {
    private $userModel;
    private $postModel;
    
    public function __construct() {
        $this->checkAuth();
        $this->userModel = new User();
        $this->postModel = new Post();
    }
    
    private function checkAuth() {
        if (!hasSession('user_id')) {
            header('Location: ' . url('auth/login'));
            exit();
        }
    }
    
    public function index() {
        $keyword = isset($_GET['q']) ? trim($_GET['q']) : '';
        
        if (empty($keyword)) {
            header('Location: ' . url('posts'));
            exit();
        }
        
        $users = $this->userModel->search($keyword);
        $posts = $this->postModel->search($keyword);
        
        require_once __DIR__ . '/../views/search/index.php';
    }
}
?>