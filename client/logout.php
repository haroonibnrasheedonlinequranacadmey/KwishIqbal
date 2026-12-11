<?php
require_once __DIR__.'/../includes/portal-auth.php';
$token=portal_access_token();
if($token){try{ $base=rtrim((string)getenv('SUPABASE_URL'),'/');$key=(string)getenv('SUPABASE_PUBLISHABLE_KEY');$ch=curl_init($base.'/auth/v1/logout');curl_setopt_array($ch,[CURLOPT_POST=>true,CURLOPT_RETURNTRANSFER=>true,CURLOPT_HTTPHEADER=>['apikey: '.$key,'Authorization: Bearer '.$token]]);curl_exec($ch);curl_close($ch);}catch(Throwable $e){}}
portal_clear_session(); session_regenerate_id(true); redirect('login.php');
