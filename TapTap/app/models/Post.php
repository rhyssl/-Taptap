<?php
require_once ROOT_PATH . '/config/bootstrap.php';

class Post {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create($user_id, $content, $image = null) {
        $stmt = $this->db->prepare("INSERT INTO posts (user_id, content, image) VALUES (?, ?, ?)");
        return $stmt->execute([$user_id, $content, $image]);
    }

    public function findAll($offset = 0, $limit = 20) {
        $offset = (int)$offset;
        $limit = (int)$limit;

        $stmt = $this->db->prepare("
            SELECT p.*, u.username, u.full_name, u.profile_image
            FROM posts p
            LEFT JOIN users u ON p.user_id = u.id
            ORDER BY p.created_at DESC
            LIMIT :limit OFFSET :offset
        ");
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($posts as &$post) {
            $likeStmt = $this->db->prepare("SELECT COUNT(*) FROM likes WHERE post_id = ?");
            $likeStmt->execute([$post['id']]);
            $post['like_count'] = (int)$likeStmt->fetchColumn();

            $commentStmt = $this->db->prepare("SELECT COUNT(*) FROM comments WHERE post_id = ?");
            $commentStmt->execute([$post['id']]);
            $post['comment_count'] = (int)$commentStmt->fetchColumn();
        }
        return $posts;
    }

    public function findById($id) {
        $stmt = $this->db->prepare("
            SELECT p.*, u.username, u.full_name, u.profile_image
            FROM posts p
            LEFT JOIN users u ON p.user_id = u.id
            WHERE p.id = ?
        ");
        $stmt->execute([$id]);
        $post = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($post) {
            $likeStmt = $this->db->prepare("SELECT COUNT(*) FROM likes WHERE post_id = ?");
            $likeStmt->execute([$post['id']]);
            $post['like_count'] = (int)$likeStmt->fetchColumn();

            $commentStmt = $this->db->prepare("SELECT COUNT(*) FROM comments WHERE post_id = ?");
            $commentStmt->execute([$post['id']]);
            $post['comment_count'] = (int)$commentStmt->fetchColumn();
        }
        return $post;
    }

    public function findByUser($user_id) {
        $stmt = $this->db->prepare("
            SELECT p.*, u.username, u.full_name, u.profile_image
            FROM posts p
            LEFT JOIN users u ON p.user_id = u.id
            WHERE p.user_id = ?
            ORDER BY p.created_at DESC
        ");
        $stmt->execute([$user_id]);
        $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($posts as &$post) {
            $likeStmt = $this->db->prepare("SELECT COUNT(*) FROM likes WHERE post_id = ?");
            $likeStmt->execute([$post['id']]);
            $post['like_count'] = (int)$likeStmt->fetchColumn();

            $commentStmt = $this->db->prepare("SELECT COUNT(*) FROM comments WHERE post_id = ?");
            $commentStmt->execute([$post['id']]);
            $post['comment_count'] = (int)$commentStmt->fetchColumn();
        }
        return $posts;
    }

    public function update($id, $content, $image = null) {
        if ($image !== null) {
            $stmt = $this->db->prepare("UPDATE posts SET content = ?, image = ?, updated_at = NOW() WHERE id = ?");
            return $stmt->execute([$content, $image, $id]);
        } else {
            $stmt = $this->db->prepare("UPDATE posts SET content = ?, updated_at = NOW() WHERE id = ?");
            return $stmt->execute([$content, $id]);
        }
    }

    public function delete($id) {
        $stmt = $this->db->prepare("SELECT image FROM posts WHERE id = ?");
        $stmt->execute([$id]);
        $post = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($post && $post['image']) {
            $imagePath = ROOT_PATH . '/public/' . $post['image'];
            if (file_exists($imagePath)) unlink($imagePath);
        }
        $stmt = $this->db->prepare("DELETE FROM posts WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function search($keyword) {
        $stmt = $this->db->prepare("
            SELECT p.*, u.username, u.full_name, u.profile_image
            FROM posts p
            LEFT JOIN users u ON p.user_id = u.id
            WHERE p.content LIKE ?
            ORDER BY p.created_at DESC
            LIMIT 20
        ");
        $search = "%$keyword%";
        $stmt->execute([$search]);
        $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($posts as &$post) {
            $likeStmt = $this->db->prepare("SELECT COUNT(*) FROM likes WHERE post_id = ?");
            $likeStmt->execute([$post['id']]);
            $post['like_count'] = (int)$likeStmt->fetchColumn();

            $commentStmt = $this->db->prepare("SELECT COUNT(*) FROM comments WHERE post_id = ?");
            $commentStmt->execute([$post['id']]);
            $post['comment_count'] = (int)$commentStmt->fetchColumn();
        }
        return $posts;
    }
}