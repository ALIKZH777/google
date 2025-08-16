<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Psyno - اپلیکیشن روانشناسی</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
    <!-- You can add a link to an icon library like Font Awesome here if needed -->
</head>
<body>
    <div class="container">
        <header class="app-header">
            <a href="<?= BASE_URL ?>">
                <img src="https://psynoland.ir/passlogo.webp" alt="Psyno Logo" class="logo">
            </a>
            <?php if (isset($_SESSION['user'])): ?>
                <a href="<?= BASE_URL ?>/profile">
                    <img src="<?= $_SESSION['user']['profile_pic'] ?? 'https://psynoland.ir/default-profile.webp' ?>" alt="Profile" class="profile-pic">
                </a>
            <?php endif; ?>
        </header>
        <main class="main-content">
