<?php
if (!isset($_SESSION['user']) || $_SESSION['user']['user_type'] !== 'admin') {
    header('Location: ' . BASE_URL . '/login');
    exit;
}
require_once __DIR__ . '/../partials/header.php';
?>

<div class="panel-container">
    <h2>مدیریت کاربران</h2>
    <p>در این بخش تمام کاربران سیستم را مشاهده و مدیریت کنید.</p>

    <!-- Placeholder for users list -->
    <div class="list-item">
        <p><strong>نام کاربری:</strong> user_sample</p>
        <p><strong>ایمیل:</strong> user@example.com</p>
        <p><strong>نقش:</strong> کاربر</p>
    </div>
    <div class="list-item">
        <p><strong>نام کاربری:</strong> psychologist_sample</p>
        <p><strong>ایمیل:</strong> psychologist@example.com</p>
        <p><strong>نقش:</strong> روانشناس (تایید شده)</p>
    </div>
</div>

<style>
.panel-container { padding: 20px; }
.list-item { background: #fff; border: 1px solid var(--light-gray); border-radius: var(--border-radius); padding: 15px; margin-bottom: 15px; }
</style>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
