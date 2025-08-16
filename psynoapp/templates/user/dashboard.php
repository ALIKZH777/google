<?php
// A simple guard to ensure user is logged in
if (!isset($_SESSION['user']) || $_SESSION['user']['user_type'] !== 'user') {
    header('Location: ' . BASE_URL . '/login');
    exit;
}
$username = htmlspecialchars($_SESSION['user']['username']);
require_once __DIR__ . '/../partials/header.php';
?>

<div class="dashboard-container">
    <div class="welcome-banner">
        <h3>سلام، <?= $username ?>!</h3>
        <p>خوشحالم که دوباره می‌بینمت. امروز چه حسی داری؟</p>
    </div>

    <!-- Mood Tracker -->
    <div class="mood-tracker-card">
        <h4>ثبت حس امروز</h4>
        <div class="mood-icons">
            <button class="mood-icon">😊</button>
            <button class="mood-icon">🙂</button>
            <button class="mood-icon">😐</button>
            <button class="mood-icon">😟</button>
            <button class="mood-icon">😠</button>
        </div>
    </div>

    <!-- Uplifting Message Placeholder -->
    <div class="uplifting-quote-card">
        <p>"مهم نیست که چقدر آهسته حرکت می‌کنی، تا زمانی که متوقف نشوی."</p>
        <small>- کنفوسیوس</small>
    </div>

    <!-- Quick Actions Grid -->
    <div class="quick-actions-grid">
        <a href="<?= BASE_URL ?>/chat" class="action-card">
            <span class="action-icon">💬</span>
            <span>چت با دستیار</span>
        </a>
        <a href="<?= BASE_URL ?>/journal" class="action-card">
            <span class="action-icon">📝</span>
            <span>یادداشت روزانه</span>
        </a>
        <a href="<?= BASE_URL ?>/meditation" class="action-card">
            <span class="action-icon">🧘</span>
            <span>مدیتیشن</span>
        </a>
        <a href="<?= BASE_URL ?>/tests" class="action-card">
            <span class="action-icon">📊</span>
            <span>تست‌های روانشناسی</span>
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
