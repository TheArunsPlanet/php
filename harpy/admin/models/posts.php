<?php
require_once __DIR__ . '/../../config/config.php';

class Posts {
    private $config;
    private $conn;

    public function __construct() {
        $this->config = new Config();
    }

    public function create($title, $content, $user_id) {
        $conn = $this->config->getConnection();

        try {
            // Validate input
            if (empty($title) || empty($content) || empty($user_id)) {
                return [
                    'success' => false,
                    'message' => 'Title, content, and user ID are required.'
                ];
            }

            $stmt = $conn->prepare("
                INSERT INTO posts (title, content, user_id)
                VALUES (:title, :content, :user_id)
            ");

            $result = $stmt->execute([
                'title' => $title,
                'content' => $content,
                'user_id' => $user_id
            ]);

            if ($result) {
                return [
                    'success' => true,
                    'message' => '✅ Post created successfully!'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to create post.'
                ];
            }

        } catch (PDOException $e) {
            // Log the error for debugging
            error_log('Database Error: ' . $e->getMessage());
            
            // Handle duplicate entries and other DB errors
            if ($e->getCode() == 23000) {
                $msg = $e->getMessage();

                if (str_contains($msg, 'title')) {
                    return [
                        'success' => false,
                        'message' => '⚠️ A post with this title already exists.'
                    ];
                } else {
                    return [
                        'success' => false,
                        'message' => '⚠️ Duplicate entry detected.'
                    ];
                }
            }

            // Other database errors
            return [
                'success' => false,
                'message' => '❌ Database error: ' . $e->getMessage()
            ];
        }
    }

    public function getPosts($user_id = null) {
        $conn = $this->config->getConnection();

        try {
            if ($user_id) {
                $stmt = $conn->prepare("SELECT * FROM posts WHERE user_id = :user_id ORDER BY created_at DESC");
                $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
                $stmt->execute();
            } else {
                $stmt = $conn->prepare("SELECT * FROM posts ORDER BY created_at DESC");
                $stmt->execute();
            }
            
            $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return [
                'success' => true,
                'posts' => $posts
            ];

        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => '❌ Database error: ' . $e->getMessage()
            ];
        }
    }
    
    public function getPostById($id, $user_id = null) {
        $conn = $this->config->getConnection();

        try {
            $sql = "SELECT * FROM posts WHERE id = :id";
            $params = [':id' => $id];
            
            if ($user_id) {
                $sql .= " AND user_id = :user_id";
                $params[':user_id'] = $user_id;
            }
            
            $stmt = $conn->prepare($sql);
            $stmt->execute($params);
            
            $post = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($post) {
                return [
                    'success' => true,
                    'post' => $post
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Post not found or access denied.'
                ];
            }
            
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => '❌ Database error: ' . $e->getMessage()
            ];
        }
    }
     // Update post
    public function updatePost($id, $title, $content) {
        $conn = $this->config->getConnection();

        try {
            $stmt = $conn->prepare("
                UPDATE posts 
                SET title = :title, content = :content, updated_at = NOW() 
                WHERE id = :id
            ");
            $success = $stmt->execute([
                ':title' => $title,
                ':content' => $content,
                ':id' => $id
            ]);

            return ['success' => $success];

        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => '❌ Database error: ' . $e->getMessage()
            ];
        }
    }

    // Delete post
    public function deletePost($id) {
        $conn = $this->config->getConnection();

        try {
            $stmt = $conn->prepare("DELETE FROM posts WHERE id = :id");
            $success = $stmt->execute([':id' => $id]);

            return ['success' => $success];

        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => '❌ Database error: ' . $e->getMessage()
            ];
        }
    }

}

