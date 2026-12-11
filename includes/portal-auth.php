<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/supabase-client.php';

function portal_auth_request(string $endpoint, array $payload = [], ?string $token = null): array {
    $base = rtrim((string)getenv('SUPABASE_URL'), '/');
    $key = (string)getenv('SUPABASE_PUBLISHABLE_KEY');
    if ($base === '' || $key === '') throw new RuntimeException('Supabase is not configured on this PHP host.');
    if (!function_exists('curl_init')) throw new RuntimeException('PHP cURL extension is required.');
    $headers = ['apikey: '.$key, 'Content-Type: application/json', 'Accept: application/json'];
    if ($token) $headers[] = 'Authorization: Bearer '.$token;
    else $headers[] = 'Authorization: Bearer '.$key;
    $ch = curl_init($base.'/auth/v1/'.ltrim($endpoint,'/'));
    curl_setopt_array($ch, [CURLOPT_POST=>true,CURLOPT_RETURNTRANSFER=>true,CURLOPT_HTTPHEADER=>$headers,CURLOPT_POSTFIELDS=>json_encode($payload,JSON_THROW_ON_ERROR),CURLOPT_CONNECTTIMEOUT=>8,CURLOPT_TIMEOUT=>20,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2]);
    $body = curl_exec($ch); $status = (int)curl_getinfo($ch,CURLINFO_HTTP_CODE); $error = curl_error($ch); curl_close($ch);
    if ($body === false) throw new RuntimeException('Authentication service unavailable: '.$error);
    $data = json_decode((string)$body,true);
    if ($status < 200 || $status >= 300) {
        $message = is_array($data) ? ($data['msg'] ?? $data['message'] ?? $data['error_description'] ?? 'Authentication failed') : 'Authentication failed';
        throw new RuntimeException((string)$message);
    }
    return is_array($data) ? $data : [];
}

function portal_store_session(array $session): void {
    if (empty($session['access_token']) || empty($session['refresh_token'])) throw new RuntimeException('Supabase did not return a complete session.');
    session_regenerate_id(true);
    $_SESSION['portal_access_token'] = (string)$session['access_token'];
    $_SESSION['portal_refresh_token'] = (string)$session['refresh_token'];
    $_SESSION['portal_expires_at'] = time() + (int)($session['expires_in'] ?? 3600);
}

function portal_clear_session(): void {
    unset($_SESSION['portal_access_token'],$_SESSION['portal_refresh_token'],$_SESSION['portal_expires_at'],$_SESSION['portal_user']);
}

function portal_access_token(): ?string {
    $access = $_SESSION['portal_access_token'] ?? null;
    if (!$access) return null;
    if ((int)($_SESSION['portal_expires_at'] ?? 0) < time()+90) {
        $refresh = (string)($_SESSION['portal_refresh_token'] ?? '');
        if ($refresh === '') { portal_clear_session(); return null; }
        try { portal_store_session(portal_auth_request('token?grant_type=refresh_token',['refresh_token'=>$refresh])); }
        catch (Throwable $e) { portal_clear_session(); return null; }
        $access = $_SESSION['portal_access_token'] ?? null;
    }
    return is_string($access) ? $access : null;
}

function portal_user(): ?array {
    $token = portal_access_token();
    if (!$token) return null;
    try {
        $base = rtrim((string)getenv('SUPABASE_URL'), '/');
        $key = (string)getenv('SUPABASE_PUBLISHABLE_KEY');
        $ch = curl_init($base.'/auth/v1/user');
        curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_HTTPHEADER=>['apikey: '.$key,'Authorization: Bearer '.$token,'Accept: application/json'],CURLOPT_CONNECTTIMEOUT=>8,CURLOPT_TIMEOUT=>15,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2]);
        $body=curl_exec($ch); $status=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE); curl_close($ch);
        $user=json_decode((string)$body,true);
        if ($status!==200 || !is_array($user) || empty($user['id'])) { portal_clear_session(); return null; }
        $_SESSION['portal_user']=['id'=>$user['id'],'email'=>$user['email']??'','user_metadata'=>$user['user_metadata']??[]];
        return $_SESSION['portal_user'];
    } catch (Throwable $e) { return null; }
}

function portal_db(): SupabaseClient {
    $token = portal_access_token();
    if (!$token) throw new RuntimeException('Please sign in again.');
    return new SupabaseClient($token);
}

function portal_require_user(): array {
    $user=portal_user();
    if (!$user) { $dir=basename(dirname((string)($_SERVER['SCRIPT_NAME']??''))); header('Location: '.($dir==='portal-admin'?'../client/login.php':'login.php')); exit; }
    return $user;
}

function portal_is_admin(array $user): bool {
    try {
        $rows=(new SupabaseClient((string)portal_access_token()))->request('GET','user_roles',['select'=>'role','user_id'=>'eq.'.$user['id'],'role'=>'eq.admin','limit'=>'1']);
        return !empty($rows);
    } catch (Throwable $e) { return false; }
}

function portal_require_admin(): array {
    $user=portal_require_user();
    if (!portal_is_admin($user)) { http_response_code(403); exit('Administrator access required.'); }
    return $user;
}

function portal_log_admin_action(array $user,string $action,?string $entityType=null,?string $entityId=null,array $details=[]):void {
    try { portal_db()->request('POST','activity_logs',['actor_id'=>$user['id'],'action'=>mb_substr($action,0,120),'entity_type'=>$entityType,'entity_id'=>$entityId,'details'=>$details]); }
    catch (Throwable $e) { error_log('Admin activity log failed: '.$e->getMessage()); }
}

function portal_csrf_field(): string { return '<input type="hidden" name="csrf_token" value="'.e(csrf_token()).'">'; }


function portal_storage_request(string $method,string $endpoint,$body=null,string $contentType='application/json'):array {
    $base=rtrim((string)getenv('SUPABASE_URL'),'/');$key=(string)getenv('SUPABASE_PUBLISHABLE_KEY');$token=portal_access_token();
    if($base===''||$key===''||!$token)throw new RuntimeException('Storage session is unavailable.');
    $headers=['apikey: '.$key,'Authorization: Bearer '.$token,'Accept: application/json'];
    if($body!==null)$headers[]='Content-Type: '.$contentType;
    $ch=curl_init($base.'/storage/v1/'.ltrim($endpoint,'/'));
    curl_setopt_array($ch,[CURLOPT_CUSTOMREQUEST=>strtoupper($method),CURLOPT_RETURNTRANSFER=>true,CURLOPT_HTTPHEADER=>$headers,CURLOPT_CONNECTTIMEOUT=>10,CURLOPT_TIMEOUT=>60,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2]);
    if($body!==null)curl_setopt($ch,CURLOPT_POSTFIELDS,is_string($body)?$body:json_encode($body,JSON_THROW_ON_ERROR));
    $response=curl_exec($ch);$status=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);$err=curl_error($ch);curl_close($ch);
    if($response===false)throw new RuntimeException('Storage transport error: '.$err);
    $data=json_decode((string)$response,true);
    if($status<200||$status>=300){$message=is_array($data)?($data['message']??$data['error']??'Storage request failed'):'Storage request failed';throw new RuntimeException((string)$message);}
    return is_array($data)?$data:[];
}
function portal_storage_path(string $path):string {
    return implode('/',array_map('rawurlencode',explode('/',$path)));
}

function portal_layout_start(string $title, string $active='dashboard'): void {
    $user=$_SESSION['portal_user']??[];
    $name=(string)($user['user_metadata']['full_name']??$user['email']??'Account');
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>'.e($title).' | Kawish Iqbal Portal</title><link rel="stylesheet" href="../assets/css/style.css"><style>
    .portal-shell{min-height:100vh;background:var(--soft);padding:30px 0 60px}.portal-wrap{width:min(1120px,calc(100% - 32px));margin:auto}.portal-head{display:flex;align-items:center;justify-content:space-between;gap:18px;background:var(--card);border:1px solid var(--line);border-radius:16px;padding:16px 20px;margin-bottom:22px}.portal-nav{display:flex;gap:8px;flex-wrap:wrap}.portal-nav a{padding:9px 12px;border-radius:8px;font-size:11px;color:var(--muted)}.portal-nav a.active,.portal-nav a:hover{background:var(--navy);color:white}.portal-card{background:var(--card);border:1px solid var(--line);border-radius:14px;padding:22px;margin-bottom:16px}.portal-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}.portal-stat strong{display:block;font-size:30px}.portal-stat small{font-size:10px;color:var(--muted)}.portal-form{display:grid;gap:12px}.portal-form label{display:grid;gap:6px;font-size:11px;font-weight:700}.portal-form input,.portal-form textarea,.portal-form select{width:100%;padding:12px;border:1px solid var(--line);border-radius:9px;background:var(--paper);color:var(--ink)}.portal-table{width:100%;border-collapse:collapse;font-size:12px}.portal-table th,.portal-table td{text-align:left;padding:12px;border-bottom:1px solid var(--line)}.portal-muted{color:var(--muted);font-size:12px}.portal-error{background:#fff2f0;border:1px solid #f3c3bd;color:#9a3027;padding:12px;border-radius:8px;margin-bottom:14px}.portal-success{background:#effaf4;border:1px solid #b9dfce;color:#226b4c;padding:12px;border-radius:8px;margin-bottom:14px}@media(max-width:700px){.portal-head{align-items:flex-start;flex-direction:column}.portal-grid{grid-template-columns:1fr}.portal-table-wrap{overflow:auto}}
    </style></head><body><main class="portal-shell"><div class="portal-wrap"><header class="portal-head"><a class="brand" href="../index.php"><span class="brand-mark">&lt;/&gt;</span><span>Kawish <b>Iqbal</b><small>CLIENT WORKSPACE</small></span></a><div><b>'.e($name).'</b><div class="portal-muted">'.e((string)($user['email']??'' )).'</div></div><nav class="portal-nav"><a class="'.($active==='dashboard'?'active':'').'" href="index.php">Dashboard</a><a class="'.($active==='projects'?'active':'').'" href="projects.php">Projects</a><a class="'.($active==='messages'?'active':'').'" href="messages.php">Messages</a><a class="'.($active==='files'?'active':'').'" href="files.php">Files</a><a class="'.($active==='invoices'?'active':'').'" href="invoices.php">Invoices</a><a class="'.($active==='profile'?'active':'').'" href="profile.php">Profile</a><a href="logout.php">Sign out</a></nav></header>';
}
function portal_layout_end(): void { echo '</div></main></body></html>'; }
