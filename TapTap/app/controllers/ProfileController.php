<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Post.php';

class ProfileController {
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
    
    public function index($username = null) {
        if ($username) {
            $user = $this->userModel->findByUsername($username);
            if (!$user) {
                setSession('error', 'User not found');
                header('Location: ' . url('posts'));
                exit();
            }
        } else {
            $user = $this->userModel->findById(getSession('user_id'));
        }
        
        $posts = $this->postModel->findByUser($user['id']);
        
        require_once __DIR__ . '/../views/profile/index.php';
    }
    
    public function edit() {
        $user = $this->userModel->findById(getSession('user_id'));
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $full_name = trim($_POST['full_name'] ?? '');
            $bio = trim($_POST['bio'] ?? '');
            $profile_image = null;
            
            $errors = [];
            
            if (empty($full_name)) {
                $errors[] = 'Full name is required';
            }
            
            // Handle profile image upload
            if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
                $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                $max_size = 5 * 1024 * 1024; // 5MB
                
                if (!in_array($_FILES['profile_image']['type'], $allowed_types)) {
                    $errors[] = 'Only JPG, PNG, GIF, and WEBP images are allowed';
                }
                
                if ($_FILES['profile_image']['size'] > $max_size) {
                    $errors[] = 'Image size must be less than 5MB';
                }
                
                if (empty($errors)) {
                    $upload_dir = __DIR__ . '/../../public/assets/uploads/profiles/';
                    if (!file_exists($upload_dir)) {
                        mkdir($upload_dir, 0777, true);
                    }
                    
                    $extension = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
                    $filename = uniqid() . '.' . $extension;
                    $destination = $upload_dir . $filename;
                    
                    if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $destination)) {
                        // Delete old image if exists and not default
                        if ($user['profile_image'] && $user['profile_image'] != 'default-avatar.png' && 
                            file_exists(__DIR__ . '/../../public/assets/uploads/profiles/' . $user['profile_image'])) {
                            unlink(__DIR__ . '/../../public/assets/uploads/profiles/' . $user['profile_image']);
                        }
                        $profile_image = $filename;
                    } else {
                        $errors[] = 'Failed to upload image';
                    }
                }
            }
            
            if (empty($errors)) {
                if ($this->userModel->update(getSession('user_id'), $full_name, $bio, $profile_image)) {
                    setSession('full_name', $full_name);
                    setSession('success', 'Profile updated successfully!');
                    header('Location: ' . url('profile'));
                    exit();
                } else {
                    $errors[] = 'Failed to update profile';
                }
            }
            
            setSession('profile_errors', $errors);
            header('Location: ' . url('profile/edit'));
            exit();
        }
        
        require_once __DIR__ . '/../views/profile/edit.php';
    }
}
?>