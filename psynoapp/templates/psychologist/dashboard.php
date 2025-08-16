<?php
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['user_type'], ['psychologist', 'psychiatrist'])) {
    header('Location: ' . BASE_URL . '/login');
    exit;
}
$psychologist_name = htmlspecialchars($_SESSION['user']['username']);
require_once __DIR__ . '/../partials/header.php';
?>

<div class="dashboard-container">
    <div class="welcome-banner" style="background: linear-gradient(135deg, var(--calm-purple), var(--primary-color));">
        <h3>پنل روانشناس</h3>
        <p>خوش آمدید، دکتر <?= $psychologist_name ?>!</p>
    </div>

    <!-- Quick Actions Grid -->
    <div class="quick-actions-grid">
        <a href="<?= BASE_URL ?>/psychologist/appointments" class="action-card">
            <span class="action-icon">📅</span>
            <span>نوبت‌ها</span>
        </a>
        <a href="<?= BASE_URL ?>/psychologist/availability" class="action-card">
            <span class="action-icon">⏰</span>
            <span>تنظیم زمان</span>
        </a>
        <a href="<?= BASE_URL ?>/psychologist/clients" class="action-card">
            <span class="action-icon">👥</span>
            <span>مراجعین</span>
        </a>
        <a href="<?= BASE_URL ?>/profile" class="action-card">
            <span class="action-icon">👤</span>
            <span>پروفایل</span>
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
