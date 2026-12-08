<?php /** @var string $content rendered by App\Controller\HomeController::render() */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Mini Store') ?></title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 720px; margin: 2rem auto; padding: 0 1rem; color: #222; }
        nav a { margin-right: 1rem; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: .4rem .6rem; text-align: left; }
        input, button { padding: .4rem; }
        form.inline { display: inline; }
        .flash { padding: .5rem .8rem; margin-bottom: 1rem; border-radius: 4px; background: #e6ffed; }
        .flash.error { background: #ffe6e6; }
    </style>
</head>
<body>
<nav>
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="/products">Products</a>
        <a href="/orders">My orders</a>
        <a href="/logout">Logout</a>
    <?php else: ?>
        <a href="/login">Log in</a>
        <a href="/register">Register</a>
    <?php endif; ?>
</nav>
<h1><?= e($title ?? 'Mini Store') ?></h1>
<?php foreach ($_SESSION['flash'] ?? [] as $f): ?>
    <div class="flash<?= $f['error'] ? ' error' : '' ?>"><?= e($f['message']) ?></div>
<?php endforeach; ?>
<?php unset($_SESSION['flash']); ?>
<?= $content ?>
</body>
</html>
