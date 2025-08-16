<?php require_once __DIR__ . '/partials/header.php'; ?>

<div class="register-container">
    <h2>ایجاد حساب کاربری جدید</h2>
    <?php if(isset($_GET['error'])): ?>
        <p style="color: red;">
            <?php
                if ($_GET['error'] === 'exists') echo 'این ایمیل قبلا ثبت شده است.';
                elseif ($_GET['error'] === 'failed') echo 'خطایی در ثبت نام رخ داد.';
                else echo 'لطفا تمام فیلدها را پر کنید.';
            ?>
        </p>
    <?php endif; ?>
    <form action="<?= BASE_URL ?>/register" method="POST">
        <div class="form-group">
            <label for="username">نام کاربری</label>
            <input type="text" id="username" name="username" required>
        </div>
        <div class="form-group">
            <label for="email">ایمیل</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="password">رمز عبور</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="gender">جنسیت</label>
            <select id="gender" name="gender" required style="width: 100%; padding: 12px; border: 1px solid var(--light-gray); border-radius: var(--border-radius); font-size: 16px; box-sizing: border-box; background-color: white;">
                <option value="female">زن</option>
                <option value="male">مرد</option>
                <option value="other">دیگر</option>
            </select>
        </div>
        <p style="font-size: 12px; color: #666;">روانشناسان و روانپزشکان گرامی باید از طریق فرم جداگانه درخواست دهند.</p>
        <button type="submit" class="btn btn-primary" style="width: 100%;">ثبت نام</button>
    </form>
    <div style="text-align: center; margin-top: 20px;">
        <a href="<?= BASE_URL ?>/login">حساب کاربری دارید؟ وارد شوید</a>
    </div>
</div>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
