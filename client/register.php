<?php
require_once __DIR__.'/../includes/portal-auth.php';
if (portal_user()) redirect('index.php');
$error=''; $success='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $name=trim((string)($_POST['full_name']??'')); $email=trim((string)($_POST['email']??'')); $phone=trim((string)($_POST['phone']??'')); $password=(string)($_POST['password']??'');
    if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<10) $error='Enter your name, a valid email and a password of at least 10 characters.';
    else try {
        $data=portal_auth_request('signup',['email'=>$email,'password'=>$password,'data'=>['full_name'=>mb_substr($name,0,120),'phone'=>mb_substr($phone,0,40)]]);
        if (!empty($data['access_token'])) { portal_store_session($data); redirect('index.php'); }
        $success='Your account has been created. Please verify your email using the message sent by Supabase, then sign in.';
    } catch(Throwable $e) { $error=$e->getMessage(); }
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Client Registration | Kawish Iqbal</title><link rel="stylesheet" href="../assets/css/style.css"></head><body class="admin-body"><main class="admin-auth"><a class="brand" href="../index.php"><span class="brand-mark">&lt;/&gt;</span><span>Kawish <b>Iqbal</b><small>CLIENT PORTAL</small></span></a><h1>Create your account</h1><p>Register to request projects and track your work securely.</p><?php if($error):?><div class="notice error"><?=e($error)?></div><?php endif;?><?php if($success):?><div class="notice"><?=e($success)?></div><?php endif;?><form method="post" class="contact-form"><?=portal_csrf_field()?><label>Full name<input name="full_name" required maxlength="120" autocomplete="name"></label><label>Email<input type="email" name="email" required maxlength="190" autocomplete="email"></label><label>Phone<input name="phone" maxlength="40" autocomplete="tel"></label><label>Password<input type="password" name="password" minlength="10" required autocomplete="new-password"></label><button class="button button-primary full-button">Create client account</button></form><p class="form-note">Already registered? <a href="login.php">Sign in</a></p><a class="back-link" href="../index.php">← Back to website</a></main></body></html>
