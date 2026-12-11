<?php
require_once __DIR__.'/../includes/portal-auth.php';
if ($existing=portal_user()) redirect(portal_is_admin($existing) ? '../portal-admin/index.php' : 'index.php');
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf(); $email=trim((string)($_POST['email']??'')); $password=(string)($_POST['password']??'');
    try { $data=portal_auth_request('token?grant_type=password',['email'=>$email,'password'=>$password]); portal_store_session($data); $signedIn=portal_user(); $isAdmin=$signedIn && portal_is_admin($signedIn); if($isAdmin) portal_log_admin_action($signedIn,'admin_login','auth',$signedIn['id']); redirect($isAdmin ? '../portal-admin/index.php' : 'index.php'); }
    catch(Throwable $e) { $error=$e->getMessage(); }
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Client Login | Kawish Iqbal</title><link rel="stylesheet" href="../assets/css/style.css"></head><body class="admin-body"><main class="admin-auth"><a class="brand" href="../index.php"><span class="brand-mark">&lt;/&gt;</span><span>Kawish <b>Iqbal</b><small>CLIENT PORTAL</small></span></a><h1>Welcome back.</h1><p>Sign in to view your projects and messages.</p><?php if($error):?><div class="notice error"><?=e($error)?></div><?php endif;?><form method="post" class="contact-form"><?=portal_csrf_field()?><label>Email<input type="email" name="email" required autocomplete="username"></label><label>Password<input type="password" name="password" required autocomplete="current-password"></label><button class="button button-primary full-button">Sign in securely</button></form><p class="form-note">New here? <a href="register.php">Create an account</a> · <a href="forgot-password.php">Forgot password?</a></p><a class="back-link" href="../index.php">← Back to website</a></main></body></html>
