<?php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new User();
    }
    
    public function login() {
    // Check if already logged in
    if (isset($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . '/index.php?url=posts');
        exit();
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        
        $errors = [];
        
        if (empty($username)) $errors[] = 'Username is required';
        if (empty($password)) $errors[] = 'Password is required';
        
        if (empty($errors)) {
            $user = $this->userModel->findByUsername($username);
            
            if ($user && password_verify($password, $user['password'])) {
                // Set session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['full_name'];
                
                // Debug - verify session is set
                // var_dump($_SESSION); exit();
                
                // Redirect using absolute URL
                header('Location: ' . BASE_URL . '/index.php?url=posts');
                exit();
            } else {
                $errors[] = 'Invalid username or password';
            }
        }
        
        $_SESSION['login_errors'] = $errors;
        header('Location: ' . BASE_URL . '/index.php?url=auth/login');
        exit();
    }
    
    require_once __DIR__ . '/../views/auth/login.php';
}
    
    public function register() {
        // Check if already logged in
        if (hasSession('user_id')) {
            header('Location: ' . url('posts'));
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';
            $full_name = trim($_POST['full_name'] ?? '');
            
            $errors = [];
            
            // Validation
            if (empty($username)) $errors[] = 'Username is required';
            if (strlen($username) < 3) $errors[] = 'Username must be at least 3 characters';
            if (empty($email)) $errors[] = 'Email is required';
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email format';
            if (empty($password)) $errors[] = 'Password is required';
            if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters';
            if ($password !== $confirm_password) $errors[] = 'Passwords do not match';
            if (empty($full_name)) $errors[] = 'Full name is required';
            
            // Check if username exists
            if ($this->userModel->findByUsername($username)) {
                $errors[] = 'Username already taken';
            }
            
            // Check if email exists
            if ($this->userModel->findByEmail($email)) {
                $errors[] = 'Email already registered';
            }
            
            if (empty($errors)) {
                if ($this->userModel->create($username, $email, $password, $full_name)) {
                    setSession('register_success', 'Registration successful! Please login.');
                    header('Location: ' . url('auth/login'));
                    exit();
                } else {
                    $errors[] = 'Registration failed. Please try again.';
                }
            }
            
            setSession('register_errors', $errors);
            setSession('register_data', ['username' => $username, 'email' => $email, 'full_name' => $full_name]);
            header('Location: ' . url('auth/register'));
            exit();
        }
        
        require_once __DIR__ . '/../views/auth/register.php';
    }
    
    public function logout() {
        destroySession();
        header('Location: ' . url('auth/login'));
        exit();
    }
}
?>