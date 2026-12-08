<?php /** @var string $mode @var string|null $error @var string|null $email */ ?>
<form method="post">
    <?php if (isset($error)): ?><div class="flash error"><?= e($error) ?></div><?php endif; ?>
    <p><label>Email <input type="email" name="email" required value="<?= e($email ?? '') ?>"></label></p>
    <p><label>Password <input type="password" name="password" required minlength="8"></label></p>
    <button type="submit"><?= $mode === 'register' ? 'Register' : 'Log in' ?></button>
</form>
<p>
    <?php if ($mode === 'register'): ?>
        <a href="/login">Have an account? Log in</a>
    <?php else: ?>
        <a href="/register">No account? Register</a>
    <?php endif; ?>
</p>
