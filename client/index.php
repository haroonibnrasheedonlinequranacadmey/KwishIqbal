<?php
require_once __DIR__.'/../includes/portal-auth.php';
$user=portal_require_user(); $db=portal_db(); $error=''; $success='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    verify_csrf();
    $title=trim((string)($_POST['title']??''));$description=trim((string)($_POST['description']??''));$service=trim((string)($_POST['service_id']??''));$budget=trim((string)($_POST['budget']??''));$deadline=trim((string)($_POST['due_date']??''));
    if($title===''||mb_strlen($description)<10) $error='Please enter a project title and at least 10 characters of project details.';
    else try{
        $payload=['client_id'=>$user['id'],'title'=>mb_substr($title,0,180),'description'=>mb_substr($description,0,5000),'status'=>'requested','progress'=>0,'currency'=>'PKR'];
        if($service!=='')$payload['service_id']=$service;
        if($budget!=='' && is_numeric($budget) && (float)$budget>=0)$payload['budget']=(float)$budget;
        if($deadline!=='' && preg_match('/^\d{4}-\d{2}-\d{2}$/',$deadline))$payload['due_date']=$deadline;
        $db->request('POST','client_projects',$payload);$success='Your project request has been submitted.';
    }catch(Throwable $e){$error=$e->getMessage();}
}
$projects=$db->request('GET','client_projects',['select'=>'id,title,description,status,progress,due_date,created_at','client_id'=>'eq.'.$user['id'],'order'=>'created_at.desc']);
$services=(new SupabaseClient())->request('GET','services',['select'=>'id,title','is_published'=>'eq.true','order'=>'display_order.asc']);
$notifications=$db->request('GET','notifications',['select'=>'id,title,body,created_at,read_at','user_id'=>'eq.'.$user['id'],'order'=>'created_at.desc','limit'=>'5']);
portal_layout_start('Client Dashboard');
?>
<h1>Client dashboard</h1><p class="portal-muted">Your project activity and account overview.</p>
<?php if($error):?><div class="portal-error"><?=e($error)?></div><?php endif;?><?php if($success):?><div class="portal-success"><?=e($success)?></div><?php endif;?>
<div class="portal-grid"><section class="portal-card portal-stat"><small>YOUR PROJECTS</small><strong><?=count($projects)?></strong></section><section class="portal-card portal-stat"><small>IN PROGRESS</small><strong><?=count(array_filter($projects,fn($p)=>in_array($p['status'],['approved','in_progress','review'],true)))?></strong></section><section class="portal-card portal-stat"><small>COMPLETED</small><strong><?=count(array_filter($projects,fn($p)=>$p['status']==='completed'))?></strong></section></div>
<section class="portal-card"><h2>Request a new project</h2><form method="post" class="portal-form"><?=portal_csrf_field()?><label>Project title<input name="title" required maxlength="180"></label><label>Service<select name="service_id"><option value="">Choose a service (optional)</option><?php foreach($services as $s):?><option value="<?=e($s['id'])?>"><?=e($s['title'])?></option><?php endforeach;?></select></label><label>Project details<textarea name="description" rows="4" required minlength="10" maxlength="5000"></textarea></label><label>Estimated budget (PKR)<input name="budget" type="number" min="0" step="0.01"></label><label>Preferred deadline<input name="due_date" type="date"></label><button class="button button-primary">Submit project request</button></form></section>
<section class="portal-card"><h2>Your projects</h2><?php if(!$projects):?><p class="portal-muted">No project requests yet.</p><?php else:?><div class="portal-table-wrap"><table class="portal-table"><thead><tr><th>Project</th><th>Status</th><th>Progress</th><th>Due date</th></tr></thead><tbody><?php foreach($projects as $p):?><tr><td><?=e($p['title'])?></td><td><?=e(ucwords(str_replace('_',' ',$p['status'])))?></td><td><?= (int)$p['progress']?>%</td><td><?=e($p['due_date']??'—')?></td></tr><?php endforeach;?></tbody></table></div><?php endif;?></section>
<section class="portal-card"><h2>Recent notifications</h2><?php if(!$notifications):?><p class="portal-muted">No notifications.</p><?php else:foreach($notifications as $n):?><p><b><?=e($n['title'])?></b><br><span class="portal-muted"><?=e($n['body']??'')?> · <?=e($n['created_at'])?></span></p><?php endforeach;endif;?></section>
<?php portal_layout_end(); ?>
