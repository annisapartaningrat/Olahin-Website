<?php

require_once __DIR__ . '/includes/auth.php';

if (currentUser()) {
    redirect('dashboard.php');
}

$error  = '';
$values = ['role' => 'brand', 'name' => '', 'email' => '', 'phone' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $values = [
        'role'  => clean($_POST['role'] ?? ''),
        'name'  => clean($_POST['name'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'phone' => clean($_POST['phone'] ?? ''),
    ];

    [$newUser, $error] = registerUser(
        $values['role'],
        $values['name'],
        $values['email'],
        $values['phone'],
        $_POST['password'] ?? '',
        $_POST['password_confirm'] ?? ''
    );

    if ($newUser) {
        loginUserById($newUser['id']);
        redirect('dashboard.php?welcome=1');
    }
}

$pageTitle   = 'Register — Olahin';
$bodyClass   = 'auth-body';
require __DIR__ . '/includes/partials/header.php';
?>

<main class="auth-section">
    <div class="auth-card">
        <span class="eyebrow">JOIN THE LOOP</span>
        <h1>Create your<br><em>Olahin account.</em></h1>
        <p>Brands and garment factories list leftover textiles. Makers, designers, and recyclers find materials to give a second life.</p>

        <?php if ($error): ?>
            <div class="alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="register.php" novalidate>
            <?= csrfField() ?>

            <div class="role-options" role="radiogroup" aria-label="Account type">
                <?php foreach (ROLES as $value => $label): ?>
                    <label class="role-option">
                        <input type="radio" name="role" value="<?= e($value) ?>" <?= $values['role'] === $value ? 'checked' : '' ?>>
                        <span>
                            <strong><?= e($label) ?></strong>
                            <small><?= $value === 'brand' ? 'I have leftover textiles to list' : 'I am looking for materials to use' ?></small>
                        </span>
                    </label>
                <?php endforeach; ?>
            </div>

            <div class="auth-fields">
                <label class="field">
                    <span id="nameLabel">Brand / factory name *</span>
                    <input type="text" name="name" value="<?= e($values['name']) ?>" maxlength="80" required>
                </label>
                <label class="field">
                    <span>Email address *</span>
                    <input type="email" name="email" value="<?= e($values['email']) ?>" placeholder="you@example.com" required>
                </label>
                <label class="field">
                    <span>Phone / WhatsApp <small>(optional, shared with partners you connect with)</small></span>
                    <input type="text" name="phone" value="<?= e($values['phone']) ?>" maxlength="30">
                </label>
                <label class="field">
                    <span>Password * <small>(min. <?= MIN_PASSWORD_LENGTH ?> characters)</small></span>
                    <input type="password" name="password" minlength="<?= MIN_PASSWORD_LENGTH ?>" required>
                </label>
                <label class="field">
                    <span>Confirm password *</span>
                    <input type="password" name="password_confirm" minlength="<?= MIN_PASSWORD_LENGTH ?>" required>
                </label>
            </div>

            <button class="button button-submit" type="submit">Create account <span>↗</span></button>
        </form>

        <p class="auth-switch">Already have an account? <a href="login.php">Sign in</a></p>
    </div>
</main>

<?php
$pageScripts = ['assets/js/auth.js'];
require __DIR__ . '/includes/partials/footer.php';
