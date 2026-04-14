<?php
require_once __DIR__ . '/../../config/database.php';

class Like {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function toggle($post_id, $user_id) {
        // Check if already liked
        $stmt = $this->db->prepare("SELECT id FROM likes WHERE post_id = ? AND user_id = ?");
        $stmt->execute([$post_id, $user_id]);
        
        if ($stmt->fetch()) {
            // Unlike
            $stmt = $this->db->prepare("DELETE FROM likes WHERE post_id = ? AND user_id = ?");
            $stmt->execute([$post_id, $user_id]);
            return 'unliked';
        } else {
            // Like
            $stmt = $this->db->prepare("INSERT INTO likes (post_id, user_id) VALUES (?, ?)");
            $stmt->execute([$post_id, $user_id]);
            return 'liked';
        }
    }
    
    public function hasLiked($post_id, $user_id) {
        $stmt = $this->db->prepare("SELECT id FROM likes WHERE post_id = ? AND user_id = ?");
        $stmt->execute([$post_id, $user_id]);
        return $stmt->fetch() !== false;
    }
    
    public function count($post_id) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM likes WHERE post_id = ?");
        $stmt->execute([$post_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'];
    }
    
    public function getUserLikedPosts($user_id, $limit = 20) {
        $stmt = $this->db->prepare("
            SELECT p.* FROM posts p
            INNER JOIN likes l ON p.id = l.post_id
            WHERE l.user_id = ?
            ORDER BY l.created_at DESC
            LIMIT ?
        ");
        $stmt->execute([$user_id, $limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>