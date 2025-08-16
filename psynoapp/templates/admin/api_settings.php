<?php
if (!isset($_SESSION['user']) || $_SESSION['user']['user_type'] !== 'admin') {
    header('Location: ' . BASE_URL . '/login');
    exit;
}
require_once __DIR__ . '/../partials/header.php';
?>

<div class="panel-container">
    <h2>تنظیمات API هوش مصنوعی</h2>
    <p>در این بخش می‌توانید API Key سرویس‌های مختلف هوش مصنوعی را مدیریت کنید.</p>

    <form class="form-group">
        <label for="service">سرویس</label>
        <select id="service" name="service" style="width: 100%; padding: 12px; border: 1px solid var(--light-gray); border-radius: var(--border-radius); font-size: 16px; box-sizing: border-box; background-color: white; margin-bottom: 15px;">
            <option value="gemini">Gemini</option>
            <option value="chatgpt">ChatGPT</option>
            <option value="deepseek">DeepSeek</option>
        </select>
        <label for="api_key">API Key</label>
        <input type="text" id="api_key" name="api_key" placeholder="کلید API را وارد کنید">
        <button type="submit" class="btn btn-primary">ذخیره</button>
    </form>

</div>

<style>
.panel-container { padding: 20px; }
.form-group input { margin-bottom: 15px; }
</style>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
