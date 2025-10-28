<?php
include_once __DIR__ . '/../../config/config.php';

class Settings {
    public static function getHeader()
    {
        try {
            $db = (new Config())->getConnection();
            $stmt = $db->prepare("SELECT id, title, logo, description FROM header_settings WHERE id = 1");
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row ?: null;
        } catch (PDOException $e) {
            error_log('Database error in getHeader: ' . $e->getMessage());
            return null;
        }
    }

    public static function updateHeader($title, $logo, $description,)
    {
        try {
            $db = (new Config())->getConnection();
            $sql = "INSERT INTO header_settings (id, title, logo, description)
                    VALUES (1, :title, :logo, :description)
                    ON DUPLICATE KEY UPDATE
                        title = VALUES(title),
                        logo = VALUES(logo),
                        description = VALUES(description)";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                'title' => $title,
                'logo' => $logo,
                'description' => $description
            ]);
            return [
                'ok' => true,
                'affected' => $stmt->rowCount(),
                'message' => 'Upsert attempted'
            ];
        } catch (PDOException $e) {
            error_log('Database error in updateHeader: ' . $e->getMessage());
            return [
                'ok' => false,
                'affected' => 0,
                'message' => $e->getMessage()
            ];
        }
    }
}
