<?php
require_once __DIR__ . '/includes/config.php';
$count = (int)db()->query('SELECT COUNT(*) FROM admins')->fetchColumn();
$setupToken = (string)getenv('LEGACY_ADMIN_SETUP_TOKEN');
$message = '';
if ($count > 0) {
    $message = 'A legacy admin already exists. Remove this setup file from the server.';
} elseif ($setupToken === '') {
    $message = 'Setup is disabled. Set LEGACY_ADMIN_SETUP_TOKEN in hosting environment variables to enable one-time setup, then remove this file after use.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $providedToken = (string)($_POST['setup_token'] ?? '');
    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    if (!hash_equals($setupToken, $providedToken)) {
        $message = 'Setup authorization failed.';
    } elseif ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 12) {
        $message = 'Enter a name, valid email and a password of at least 12 characters.';
    } else {
        $stmt = db()->prepare('INSERT INTO admins (name,email,password_hash) VALUES (?,?,?)');
        $stmt->execute([$name,$email,password_hash($password, PASSWORD_DEFAULT)]);
        $message = 'Legacy admin account created. Remove setup-admin.php from the server now.';
        $count = 1;
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Set up legacy admin</title><link rel="stylesheet" href="assets/css/style.css"></head><body class="admin-body"><main class="admin-auth"><a class="brand" href="index.php"><span class="brand-mark">&lt;/&gt;</span><span>Kawish <b>Iqbal</b><small>PORTFOLIO SETUP</small></span></a><h1>Create legacy admin account</h1><p>Temporary setup for the separate MySQL-based legacy admin only.</p><?php if ($message): ?><div class="notice"><?= e($message) ?></div><?php endif; ?><?php if ($count===0 && $setupToken!=='' && !str_contains($message,'created')): ?><form method="post" class="contact-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>One-time setup token<input name="setup_token" type="password" required autocomplete="off"></label><label>Name<input name="name" required maxlength="120"></label><label>Email<input name="email" type="email" required maxlength="190"></label><label>Password<input name="password" type="password" minlength="12" required autocomplete="new-password"></label><button class="button button-primary full-button">Create legacy admin</button></form><?php endif; ?><p class="form-note">Remove this file from the production server immediately after use.</p></main></body></html>
