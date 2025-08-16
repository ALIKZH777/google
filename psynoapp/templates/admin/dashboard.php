<?php
if (!isset($_SESSION['user']) || $_SESSION['user']['user_type'] !== 'admin') {
    header('Location: ' . BASE_URL . '/login');
    exit;
}
$admin_name = htmlspecialchars($_SESSION['user']['username']);
require_once __DIR__ . '/../partials/header.php';
?>

<div class="dashboard-container">
    <div class="welcome-banner" style="background: linear-gradient(135deg, #FF6B6B, #556270);">
        <h3>پنل مدیریت کل</h3>
        <p>خوش آمدید، <?= $admin_name ?>!</p>
    </div>

    <!-- Quick Actions Grid -->
    <div class="quick-actions-grid">
        <a href="<?= BASE_URL ?>/admin/applications" class="action-card">
            <span class="action-icon">✅</span>
            <span>درخواست‌های پذیرش</span>
        </a>
        <a href="<?= BASE_URL ?>/admin/users" class="action-card">
            <span class="action-icon">👨‍👩‍👧‍👦</span>
            <span>مدیریت کاربران</span>
        </a>
        <a href="<?= BASE_URL ?>/admin/api-settings" class="action-card">
            <span class="action-icon">🔑</span>
            <span>تنظیمات API</span>
        </a>
        <a href="<?= BASE_URL ?>/profile" class="action-card">
            <span class="action-icon">👤</span>
            <span>پروفایل</span>
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
