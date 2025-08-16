<?php

namespace App\Models;

use App\Core\Database;

class ChatLog {
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function saveMessage($userId, $message, $sender) {
        $stmt = $this->db->prepare(
            "INSERT INTO ai_chat_logs (user_id, message, sender) VALUES (:user_id, :message, :sender)"
        );

        return $stmt->execute([
            'user_id' => $userId,
            'message' => $message,
            'sender' => $sender
        ]);
    }

    public function getHistory($userId) {
        $stmt = $this->db->prepare("SELECT * FROM ai_chat_logs WHERE user_id = :user_id ORDER BY timestamp ASC");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }
}
