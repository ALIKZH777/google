<?php
if (!isset($_SESSION['user']) || $_SESSION['user']['user_type'] !== 'admin') {
    header('Location: ' . BASE_URL . '/login');
    exit;
}
require_once __DIR__ . '/../partials/header.php';
?>

<div class="panel-container">
    <h2>بررسی درخواست‌های پذیرش</h2>
    <p>در این بخش می‌توانید درخواست‌های روانشناسان و روانپزشکان برای پیوستن به ساینو را مدیریت کنید.</p>

    <!-- Placeholder for applications list -->
    <div class="list-item">
        <p><strong>نام متقاضی:</strong> دکتر نمونه</p>
        <p><strong>تخصص:</strong> روانشناسی بالینی</p>
        <p><strong>شماره نظام پزشکی:</strong> ۱۲۳۴۵</p>
        <div>
            <button class="btn btn-primary" style="background-color: var(--calm-green);">تایید</button>
            <button class="btn" style="background-color: #FF3B30; color: white;">رد</button>
        </div>
    </div>
</div>

<style>
.panel-container { padding: 20px; }
.list-item { background: #fff; border: 1px solid var(--light-gray); border-radius: var(--border-radius); padding: 15px; margin-bottom: 15px; }
.list-item div { margin-top: 10px; }
</style>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
