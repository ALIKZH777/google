<?php
if (!isset($_SESSION['user'])) {
    header('Location: ' . BASE_URL . '/login');
    exit;
}

$user_gender = $_SESSION['user']['gender'] ?? 'female';
$ai_name = $user_gender === 'male' ? 'مهرداد' : 'مهرنوش';
$ai_avatar = $user_gender === 'male' ? 'https://psynoland.ir/mehrdad.webp' : 'https://psynoland.ir/mehnoosh.webp';

require_once __DIR__ . '/../partials/header.php';
?>

<style>
.chat-container { display: flex; flex-direction: column; height: 100%; }
.chat-header { padding: 15px; border-bottom: 1px solid var(--light-gray); display: flex; align-items: center; background: #fff; z-index: 1; }
.chat-header img { width: 45px; height: 45px; border-radius: 50%; margin-left: 15px; }
.chat-header h4 { margin: 0; font-size: 18px; }
.chat-box { flex-grow: 1; padding: 20px; overflow-y: auto; display: flex; flex-direction: column; }
.chat-message { max-width: 75%; padding: 12px 18px; border-radius: 20px; margin-bottom: 15px; line-height: 1.5; animation: fadeIn 0.3s ease-in-out; }
.ai-message { background-color: var(--secondary-color); color: var(--text-color); align-self: flex-start; border-bottom-left-radius: 4px; }
.user-message { background-color: var(--primary-color); color: white; align-self: flex-end; border-bottom-right-radius: 4px; }
.chat-input-form { display: flex; padding: 15px; border-top: 1px solid var(--light-gray); background: #fff; }
.chat-input-form input { flex-grow: 1; border: 1px solid var(--light-gray); border-radius: 20px; padding: 10px 20px; font-size: 16px; }
.chat-input-form button { background: none; border: none; font-size: 24px; color: var(--primary-color); cursor: pointer; margin-right: 10px; }
.emergency-notice { padding: 10px; background-color: #ffdddd; border: 1px solid #ffaaaa; text-align: center; font-size: 14px; margin: 15px; border-radius: 10px; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
.typing-indicator { align-self: flex-start; margin-bottom: 15px; }
.typing-indicator span { display: inline-block; width: 8px; height: 8px; border-radius: 50%; background-color: #ccc; margin: 0 2px; animation: typing 1s infinite; }
.typing-indicator span:nth-child(2) { animation-delay: 0.2s; }
.typing-indicator span:nth-child(3) { animation-delay: 0.4s; }
@keyframes typing { 0%, 100% { opacity: 0.3; } 50% { opacity: 1; } }
</style>

<div class="chat-container">
    <div class="chat-header">
        <img src="<?= $ai_avatar ?>" alt="<?= $ai_name ?>">
        <h4>چت با <?= $ai_name ?></h4>
    </div>
    <div class="chat-box" id="chat-box">
        <div class="chat-message ai-message">
            سلام، من <?= $ai_name ?> هستم، دستیار هوشمند ساینو. چطور میتونم امروز کمکت کنم؟
        </div>
        <!-- Messages will be dynamically added here -->
    </div>
    <form class="chat-input-form" id="chat-form">
        <input type="text" id="message-input" placeholder="پیام خود را بنویسید..." autocomplete="off">
        <button type="submit">➤</button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const chatForm = document.getElementById('chat-form');
    const messageInput = document.getElementById('message-input');
    const chatBox = document.getElementById('chat-box');
    const apiUrl = '<?= BASE_URL ?>/api/chat/send';

    const addMessage = (message, sender) => {
        const messageDiv = document.createElement('div');
        messageDiv.classList.add('chat-message', sender === 'user' ? 'user-message' : 'ai-message');
        messageDiv.textContent = message;
        chatBox.appendChild(messageDiv);
        chatBox.scrollTop = chatBox.scrollHeight;
    };

    const showTypingIndicator = () => {
        const indicator = document.createElement('div');
        indicator.classList.add('typing-indicator');
        indicator.id = 'typing-indicator';
        indicator.innerHTML = '<span></span><span></span><span></span>';
        chatBox.appendChild(indicator);
        chatBox.scrollTop = chatBox.scrollHeight;
    };

    const hideTypingIndicator = () => {
        const indicator = document.getElementById('typing-indicator');
        if (indicator) {
            indicator.remove();
        }
    };

    chatForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const message = messageInput.value.trim();
        if (!message) return;

        addMessage(message, 'user');
        messageInput.value = '';
        showTypingIndicator();

        try {
            const response = await fetch(apiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ message: message }),
            });

            hideTypingIndicator();

            if (!response.ok) {
                addMessage('خطایی در ارتباط با سرور رخ داد.', 'ai');
                return;
            }

            const data = await response.json();
            if (data.reply) {
                addMessage(data.reply, 'ai');
            } else if (data.error) {
                addMessage(`خطا: ${data.error}`, 'ai');
            }

        } catch (error) {
            hideTypingIndicator();
            addMessage('یک خطای غیرمنتظره رخ داد. لطفاً اتصال اینترنت خود را بررسی کنید.', 'ai');
        }
    });
});
</script>

<?php
// We are overriding the main footer here because the chat UI needs to take the full height
?>
    </div>
</body>
</html>
