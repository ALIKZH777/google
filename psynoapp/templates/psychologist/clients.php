<?php
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['user_type'], ['psychologist', 'psychiatrist'])) {
    header('Location: ' . BASE_URL . '/login');
    exit;
}
require_once __DIR__ . '/../partials/header.php';
?>

<div class="panel-container">
    <h2>لیست مراجعین</h2>
    <p>لیست تمام مراجعینی که از شما نوبت گرفته‌اند.</p>

    <!-- Placeholder for clients list -->
    <a href="#" class="list-item" style="display: block; text-decoration: none; color: inherit;">
        <p><strong>نام:</strong> کاربر نمونه ۱</p>
        <p><strong>آخرین نوبت:</strong> ۱۴۰۴/۰۵/۰۱</p>
    </a>
     <a href="#" class="list-item" style="display: block; text-decoration: none; color: inherit;">
        <p><strong>نام:</strong> کاربر نمونه ۲</p>
        <p><strong>آخرین نوبت:</strong> ۱۴۰۴/۰۴/۲۰</p>
    </a>
</div>

<style>
.panel-container { padding: 20px; }
.list-item { background: #fff; border: 1px solid var(--light-gray); border-radius: var(--border-radius); padding: 15px; margin-bottom: 15px; transition: background-color 0.2s; }
.list-item:hover { background-color: var(--secondary-color); }
</style>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
