<?php
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function require_login(): void {
    if (empty($_SESSION['authenticated'])) json_out(false,null,'Login diperlukan.',401,'AUTH_REQUIRED');
}
function require_csrf(): void {
    $provided=$_SERVER['HTTP_X_CSRF_TOKEN']??'';
    if (!$provided || !hash_equals(csrf_token(),$provided)) json_out(false,null,'CSRF token tidak valid.',403,'CSRF_FAILED');
}
function rate_limit(string $key,int $limit=10,int $window=300): void {
    $file=CACHE_DIR.'/rate_'.hash('sha256',$key).'.json';
    $d=read_json_file($file,['start'=>time(),'count'=>0]);
    if (time()-$d['start']>$window) $d=['start'=>time(),'count'=>0];
    $d['count']++;
    write_json_file($file,$d);
    if ($d['count']>$limit) json_out(false,null,'Terlalu banyak percobaan. Coba lagi nanti.',429,'RATE_LIMIT');
}