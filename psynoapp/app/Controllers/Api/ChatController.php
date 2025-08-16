<?php

namespace App\Controllers\Api;

use App\Models\ChatLog;

class ChatController {

    public function sendMessage() {
        header('Content-Type: application/json');

        if (!isset($_SESSION['user']['id'])) {
            echo json_encode(['error' => 'Authentication required.']);
            http_response_code(401);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);
        $userMessage = htmlspecialchars($data['message'] ?? '');

        if (empty($userMessage)) {
            echo json_encode(['error' => 'Message is empty.']);
            http_response_code(400);
            return;
        }

        $userId = $_SESSION['user']['id'];
        $chatLogModel = new ChatLog();

        // 1. Save user message to database
        $chatLogModel->saveMessage($userId, $userMessage, 'user');

        // 2. Get AI response (placeholder)
        $aiResponse = $this->getPlaceholderAiResponse($userMessage);

        // 3. Save AI response to database
        $chatLogModel->saveMessage($userId, $aiResponse, 'ai');

        // 4. Return AI response
        echo json_encode(['reply' => $aiResponse]);
    }

    private function getPlaceholderAiResponse($userMessage) {
        // This is a simple placeholder. A real implementation would be much more complex.
        // It would involve analyzing the message for keywords, checking for emergencies, etc.
        if (preg_match('/(خودکشی|مرگ|آسیب به خود)/', $userMessage)) {
            return "شنیدن این موضوع بسیار نگران‌کننده است. لطفاً به یاد داشته باش که کمک در دسترس است. فوراً با اورژانس اجتماعی با شماره ۱۲۳ تماس بگیر. آنها می‌توانند به تو کمک کنند.";
        }

        $responses = [
            "ممنون که این موضوع رو با من در میون گذاشتی. می‌شه بیشتر در موردش بگی؟",
            "درک می‌کنم. این احساسات کاملاً طبیعی هستن. چه چیزی بیشتر از همه ذهنت رو درگیر کرده؟",
            "این خیلی مهمه که در موردش صحبت می‌کنی. از چه زمانی این حس رو داری؟",
            "به نظر میاد که خیلی تحت فشار بودی. آیا اتفاق خاصی افتاده که باعث این حس شده؟"
        ];

        return $responses[array_rand($responses)];
    }
}
