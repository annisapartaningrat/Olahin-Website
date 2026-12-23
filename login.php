<?php

require_once __DIR__ . '/includes/auth.php';

$next = safeNext($_GET['next'] ?? ($_POST['next'] ?? ''));

if (currentUser()) {
    redirect($next);
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $email = trim($_POST['email'] ?? '');

    if (attemptUserLogin($email, $_POST['password'] ?? '')) {
        redirect($next);
    }

    $error = 'Email or password is incorrect.';
}

$pageTitle = 'Sign in — Olahin';
$bodyClass = 'auth-body';
require __DIR__ . '/includes/partials/header.php';
?>

<main class="auth-section">
    <div class="auth-card auth-card-narrow">
        <span class="eyebrow">WELCOME BACK</span>
        <h1>Sign in to<br><em>keep looping.</em></h1>
        <p>Manage your textile submissions or follow the materials you are interested in.</p>

        <?php if ($error): ?>
            <div class="alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <?= csrfField() ?>
            <input type="hidden" name="next" value="<?= e($next) ?>">

            <div class="auth-fields auth-fields-single">
                <label class="field">
                    <span>Email address</span>
                    <input type="email" name="email" value="<?= e($email) ?>" placeholder="you@example.com" required autofocus>
                </label>
                <label class="field">
                    <span>Password</span>
                    <input type="password" name="password" required>
                </label>
            </div>

            <button class="button button-submit" type="submit">Sign in <span>↗</span></button>
        </form>

        <div class="demo-box">
            <strong>DEMO ACCOUNTS</strong>
            <span>brand@olahin.id / brand12345</span>
            <span>seeker@olahin.id / seeker12345</span>
        </div>

        <p class="auth-switch">New to Olahin? <a href="register.php">Create an account</a></p>
    </div>
</main>

<?php
require __DIR__ . '/includes/partials/footer.php';
