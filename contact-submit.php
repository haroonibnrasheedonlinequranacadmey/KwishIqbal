<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/supabase-client.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php#contact');
$returnTo = (($_POST['return_to'] ?? '') === 'contact.php') ? 'contact.php' : 'index.php#contact';
verify_csrf();
if (!empty($_POST['website'])) {
    $_SESSION['flash']=['type'=>'success','message'=>'Thanks for reaching out. Your inquiry has been received.'];
    redirect($returnTo);
}
$now=time();
if (!empty($_SESSION['last_inquiry_at']) && ($now-(int)$_SESSION['last_inquiry_at'])<20) {
    $_SESSION['flash']=['type'=>'error','message'=>'Please wait a moment before sending another inquiry.'];
    redirect($returnTo);
}
$name=trim((string)($_POST['name']??''));$email=trim((string)($_POST['email']??''));$phone=trim((string)($_POST['phone']??''));$subject=trim((string)($_POST['subject']??''));$message=trim((string)($_POST['message']??''));
$service=trim((string)($_POST['service_required']??''));$budget=trim((string)($_POST['budget_range']??''));$preferred=(string)($_POST['preferred_contact']??'email');
if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||mb_strlen($message)<10||!in_array($preferred,['email','phone','whatsapp'],true)){
 $_SESSION['flash']=['type'=>'error','message'=>'Please check your details and try again.'];redirect($returnTo);
}
$payload=['name'=>mb_substr($name,0,120),'email'=>mb_substr($email,0,190),'phone'=>mb_substr($phone,0,40),'subject'=>mb_substr($subject,0,180),'message'=>mb_substr($message,0,5000),'service_required'=>mb_substr($service,0,120),'budget_range'=>mb_substr($budget,0,120),'preferred_contact'=>$preferred,'status'=>'new','priority'=>'normal'];
try{
 if(getenv('SUPABASE_URL') && getenv('SUPABASE_PUBLISHABLE_KEY')){
  (new SupabaseClient())->request('POST','inquiries',$payload);
 }else{
  $stmt=db()->prepare('INSERT INTO messages (name,email,subject,message) VALUES (:name,:email,:subject,:message)');
  $stmt->execute(['name'=>$payload['name'],'email'=>$payload['email'],'subject'=>$payload['subject'],'message'=>$payload['message']]);
 }
 $_SESSION['last_inquiry_at']=$now;
 $_SESSION['flash']=['type'=>'success','message'=>'Thanks for reaching out. Your inquiry has been received.'];
}catch(Throwable $e){
 $_SESSION['flash']=['type'=>'error','message'=>'The inquiry could not be saved right now. Please try again or email directly.'];
}
redirect($returnTo);
