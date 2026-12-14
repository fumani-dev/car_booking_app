<?php require __DIR__ . '/partials/header.php'; ?>

<main class="login-page">
        <section class="login-card" aria-labelledby="login-title">
            <p class="login-eyebrow"><?= $mode === 'signup' ? 'Get started' : 'Welcome back' ?></p>
            <h1 id="login-title"><?= $mode === 'signup' ? 'Create your account' : 'Log in to OpenRoad' ?></h1>
            <p class="login-intro">
                <?= $mode === 'signup' ? 'Create an account to get started.' : 'Sign in to continue to your account.' ?>
            </p>

            <?php if ($error !== ''): ?>
            <p class="login-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <form method="post" action="login.php">
                <input type="hidden" name="mode" value="<?= htmlspecialchars($mode, ENT_QUOTES, 'UTF-8') ?>">
                <?php if ($mode === 'signup'): ?>
                <label for="username">Name</label>
                <input id="username" name="username" type="text" autocomplete="name" maxlength="100"
                    value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>" required>
                <?php endif; ?>
                <label for="email">Email address</label>
                <input id="email" name="email" type="email" autocomplete="email"
                    value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required>

                <label for="password">Password</label>
                <input id="password" name="password" type="password"
                    autocomplete="<?= $mode === 'signup' ? 'new-password' : 'current-password' ?>"
                    <?= $mode === 'signup' ? 'minlength="8"' : '' ?> required>

                <button class="login-submit"
                    type="submit"><?= $mode === 'signup' ? 'Create account' : 'Log in' ?></button>
            </form>

            <p class="login-switch">
                <?= $mode === 'signup' ? 'Already have an account?' : 'New to OpenRoad?' ?>
                <a
                    href="login.php<?= $mode === 'signup' ? '' : '?mode=signup' ?>"><?= $mode === 'signup' ? 'Log in' : 'Create an account' ?></a>
            </p>
            <a class="login-home" href="index.php">Back to browsing cars</a>

        </section>
<?php require __DIR__ . '/partials/footer.php';
