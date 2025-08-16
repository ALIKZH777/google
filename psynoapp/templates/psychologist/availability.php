<?php
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['user_type'], ['psychologist', 'psychiatrist'])) {
    header('Location: ' . BASE_URL . '/login');
    exit;
}
require_once __DIR__ . '/../partials/header.php';
?>

<div class="panel-container">
    <h2>تنظیم زمان‌های خالی</h2>
    <p>در این بخش می‌توانید تاریخ و ساعت‌هایی که برای مشاوره در دسترس هستید را مشخص کنید.</p>

    <!-- Placeholder for availability form -->
    <form class="form-group">
        <label for="date">تاریخ (شمسی)</label>
        <input type="text" id="date" name="date" placeholder="مثال: ۱۴۰۴/۰۵/۱۰">
        <label for="time">ساعت</label>
        <input type="text" id="time" name="time" placeholder="مثال: ۱۷:۰۰">
        <button type="submit" class="btn btn-primary">افزودن زمان</button>
    </form>

    <h4>زمان‌های ثبت شده:</h4>
    <div class="list-item">
        <p>۱۴۰۴/۰۵/۱۰ - ساعت ۱۷:۰۰ (رزرو نشده)</p>
    </div>
</div>

<style>
.panel-container { padding: 20px; }
.list-item { background: #fff; border: 1px solid var(--light-gray); border-radius: var(--border-radius); padding: 15px; margin-bottom: 15px; }
.form-group input { margin-bottom: 15px; }
</style>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
