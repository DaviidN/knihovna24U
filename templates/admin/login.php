<div class="auth-card">
    <h1 class="auth-card__title">Přihlášení do administrace</h1>

    <?php if ($error !== null): ?>
        <div class="alert alert--error" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="/admin/login" class="form" novalidate>
        <?= csrf_field() ?>

        <div class="form__field">
            <label for="username" class="form__label">Uživatelské jméno</label>
            <input type="text" id="username" name="username" class="form__input"
                   value="<?= e($username) ?>" autocomplete="username" required autofocus>
        </div>

        <div class="form__field">
            <label for="password" class="form__label">Heslo</label>
            <input type="password" id="password" name="password" class="form__input"
                   autocomplete="current-password" required>
        </div>

        <button type="submit" class="btn btn--primary btn--block">Přihlásit se</button>
    </form>
</div>