<?php require_once __DIR__ . '/partials/header.php'; ?>

<div class="login-container">
    <h2>ورود به حساب کاربری</h2>
    <?php if(isset($_GET['error'])): ?>
        <p style="color: red;">اطلاعات ورود نامعتبر است.</p>
    <?php endif; ?>
    <?php if(isset($_GET['success'])): ?>
        <p style="color: green;">ثبت نام با موفقیت انجام شد! لطفا وارد شوید.</p>
    <?php endif; ?>
    <form action="<?= BASE_URL ?>/login" method="POST">
        <div class="form-group">
            <label for="email">ایمیل</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="password">رمز عبور</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%;">ورود</button>
    </form>
    <div style="text-align: center; margin-top: 20px;">
        <a href="<?= BASE_URL ?>/register">حساب کاربری ندارید؟ ثبت نام کنید</a>
    </div>
</div>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
