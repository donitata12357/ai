<?php
function encrypt_token(string $token): string {
    $keyfile=private_file('secret.key');
    if (!is_file($keyfile)) {
        $key=random_bytes(32);
        if (file_put_contents($keyfile,base64_encode($key),LOCK_EX)===false) throw new RuntimeException('Gagal membuat encryption key.');
        chmod($keyfile,0600);
    }
    $key=base64_decode((string)file_get_contents($keyfile),true);
    if ($key===false||strlen($key)!==32) throw new RuntimeException('Encryption key tidak valid.');
    $iv=random_bytes(12); $tag='';
    $cipher=openssl_encrypt($token,'aes-256-gcm',$key,OPENSSL_RAW_DATA,$iv,$tag);
    if ($cipher===false) throw new RuntimeException('Gagal mengenkripsi token.');
    return base64_encode($iv.$tag.$cipher);
}
function decrypt_token(string $encoded): string {
    $key=base64_decode((string)@file_get_contents(private_file('secret.key')),true);
    $raw=base64_decode($encoded,true);
    if (!$key||strlen($key)!==32||!$raw||strlen($raw)<29) throw new RuntimeException('Data token terenkripsi tidak valid.');
    $plain=openssl_decrypt(substr($raw,28),'aes-256-gcm',$key,OPENSSL_RAW_DATA,substr($raw,0,12),substr($raw,12,16));
    if ($plain===false) throw new RuntimeException('Tidak dapat membuka token. Periksa secret.key.');
    return $plain;
}
function auth_status(): array {
    $cfg=app_config();
    return ['needs_setup'=>empty($cfg['password_hash']),'authenticated'=>!empty($_SESSION['authenticated']),'github_connected'=>!empty($cfg['token_enc']),'csrf'=>csrf_token(),'user'=>$_SESSION['user']??null];
}
function auth_setup(array $p): array {
    $cfg=app_config();
    if (!empty($cfg['password_hash'])) throw new RuntimeException('Setup sudah pernah dilakukan.');
    $password=need($p,'password'); $token=need($p,'token');
    if (strlen($password)<12) throw new RuntimeException('Password minimal 12 karakter.');
    $user=github_request_with_token($token,'/user');
    $cfg=['password_hash'=>password_hash($password,PASSWORD_DEFAULT),'token_enc'=>encrypt_token($token),'github_login'=>$user['login']??'','created_at'=>date('c')];
    save_app_config($cfg);
    session_regenerate_id(true); $_SESSION['authenticated']=true; $_SESSION['user']=['login'=>$user['login']??''];
    $_SESSION['csrf']=bin2hex(random_bytes(32));
    return ['user'=>$_SESSION['user'],'github_connected'=>true,'csrf'=>csrf_token()];
}
function github_request_with_token(string $token,string $path): array {
    $ch=curl_init('https://api.github.com'.$path);
    curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_HTTPHEADER=>['Accept: application/vnd.github+json','Authorization: Bearer '.$token,'X-GitHub-Api-Version: 2022-11-28','User-Agent: GitHub-File-Manager'],CURLOPT_CONNECTTIMEOUT=>15,CURLOPT_TIMEOUT=>30]);
    $raw=curl_exec($ch);$status=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);$err=curl_error($ch);curl_close($ch);
    if($raw===false)throw new RuntimeException('Koneksi GitHub gagal: '.$err);
    $d=json_decode($raw,true);if($status<200||$status>=300)throw new RuntimeException('Token tidak valid atau izin kurang: '.($d['message']??$status));
    return is_array($d)?$d:[];
}
function auth_login(array $p): array {
    rate_limit('login:'.($_SERVER['REMOTE_ADDR']??'unknown'),8,300);
    $cfg=app_config();$password=need($p,'password');
    if(empty($cfg['password_hash'])||!password_verify($password,$cfg['password_hash']))throw new RuntimeException('Password salah.');
    session_regenerate_id(true);$_SESSION['authenticated']=true;$_SESSION['user']=['login'=>$cfg['github_login']??''];
    $_SESSION['csrf']=bin2hex(random_bytes(32));
    return ['user'=>$_SESSION['user'],'github_connected'=>!empty($cfg['token_enc']),'csrf'=>csrf_token()];
}
function auth_connect_token(array $p): array {
    $token=need($p,'token');
    $user=github_request_with_token($token,'/user');
    $cfg=app_config();
    $cfg['token_enc']=encrypt_token($token);
    $cfg['github_login']=$user['login']??'';
    $cfg['updated_at']=date('c');
    save_app_config($cfg);
    $_SESSION['user']=['login'=>$cfg['github_login']];
    log_event('github_connected',['login'=>$cfg['github_login']]);
    return ['user'=>$_SESSION['user'],'github_connected'=>true];
}
function auth_logout(): void { $_SESSION=[];if(ini_get('session.use_cookies')){$p=session_get_cookie_params();setcookie(session_name(),'',time()-42000,$p['path'],$p['domain'],$p['secure'],$p['httponly']);}session_destroy(); }
function auth_disconnect(): void { $cfg=app_config();unset($cfg['token_enc'],$cfg['github_login']);save_app_config($cfg);$_SESSION['user']=['login'=>'']; }