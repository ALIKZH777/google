<?php
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['user_type'], ['psychologist', 'psychiatrist'])) {
    header('Location: ' . BASE_URL . '/login');
    exit;
}
require_once __DIR__ . '/../partials/header.php';
?>

<div class="panel-container">
    <h2>مدیریت نوبت‌ها</h2>
    <p>در این بخش می‌توانید نوبت‌های رزرو شده توسط مراجعین را مشاهده کنید.</p>

    <!-- Placeholder for appointments list -->
    <div class="list-item">
        <p><strong>مراجع:</strong> کاربر نمونه ۱</p>
        <p><strong>تاریخ:</strong> ۱۴۰۴/۰۵/۰۱ - <strong>ساعت:</strong> ۱۵:۰۰</p>
        <p><strong>نوع:</strong> چت</p>
    </div>
    <div class="list-item">
        <p><strong>مراجع:</strong> کاربر نمونه ۲</p>
        <p><strong>تاریخ:</strong> ۱۴۰۴/۰۵/۰۱ - <strong>ساعت:</strong> ۱۶:۳۰</p>
        <p><strong>نوع:</strong> مراجعه حضوری</p>
    </div>
</div>

<style>
.panel-container { padding: 20px; }
.list-item { background: #fff; border: 1px solid var(--light-gray); border-radius: var(--border-radius); padding: 15px; margin-bottom: 15px; }
</style>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
