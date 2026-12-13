<?php
ini_set('display_errors', '0');
register_shutdown_function(function () {
    $err = error_get_last();
    if ($err && in_array($err['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR], true)) {
        if (!headers_sent()) {
            http_response_code(500);
            header('Content-Type: application/json; charset=utf-8');
            header('Cache-Control: no-store');
        }
        echo json_encode([
            'success' => false,
            'message' => 'PHP Error: ' . $err['message'] . ' (' . basename($err['file']) . ':' . $err['line'] . ')',
            'data' => null,
            'error' => ['code' => 'PHP_FATAL']
        ], JSON_UNESCAPED_SLASHES);
    }
});
if (PHP_VERSION_ID < 80000) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => false,
        'message' => 'Versi PHP server saat ini ' . PHP_VERSION . '. Aplikasi memerlukan minimal PHP 8.0 (disarankan 8.1/8.2). Ubah di MultiPHP Manager cPanel.',
        'data' => null,
        'error' => ['code' => 'PHP_VERSION']
    ], JSON_UNESCAPED_SLASHES);
    exit;
}

require_once __DIR__.'/bootstrap.php';
if($_SERVER['REQUEST_METHOD']!=='POST')json_out(false,null,'Gunakan POST.',405,'METHOD_NOT_ALLOWED');
$b=body_json();$action=(string)($b['action']??'');$p=is_array($b['payload']??null)?$b['payload']:[];
$public=['auth.status','auth.setup','auth.login'];
if(!in_array($action,$public,true)){require_login();require_csrf();}
try {
    switch($action){
        case 'auth.status': $d=auth_status();break;
        case 'auth.setup': $d=auth_setup($p);break;
        case 'auth.login': $d=auth_login($p);break;
        case 'auth.logout': auth_logout();$d=['logged_out'=>true];break;
        case 'settings.github.disconnect': auth_disconnect();$d=['disconnected'=>true];break;
        case 'settings.github.connect': $d=auth_connect_token($p);break;
        case 'repositories.list': $d=repositories_list();break;
        case 'repositories.create': $d=repositories_create($p);break;
        case 'repositories.delete': $d=repositories_delete($p);break;
        case 'repositories.branches': $d=repositories_branches($p);break;
        case 'repositories.branch.create': $d=repositories_branch_create($p);break;
        case 'files.list': $d=files_list($p);break;
        case 'files.read': $d=files_read($p);break;
        case 'files.download': $d=files_download($p);break;
        case 'workspace.create': $d=workspace_create($p);break;
        case 'workspace.list': $d=workspace_list($p);break;
        case 'workspace.discard': $d=workspace_discard(need($p,'workspace_id'));break;
        case 'stage.list': $d=stage_list($p);break;
        case 'stage.add': $d=stage_put($p,'add');break;
        case 'stage.update': $d=stage_put($p,'modify');break;
        case 'stage.delete': $d=stage_delete($p);break;
        case 'stage.remove': $d=stage_remove($p);break;
        case 'stage.transfer': $d=stage_transfer($p);break;
        case 'commit.preview': $d=commit_preview($p);break;
        case 'commit.execute': $d=commit_execute($p);break;
        case 'zip.inspect_repo': $d=zip_inspect_repo($p);break;
        case 'zip.extract_repo': $d=zip_extract_repo($p);break;
        case 'zip.download': $d=zip_download($p);break;
        default: json_out(false,null,'Action belum tersedia: '.$action,404,'ACTION_NOT_FOUND');
    }
    json_out(true,$d);
} catch(Throwable $e) {
    log_event('api_error',['action'=>$action,'error'=>$e->getMessage()]);
    json_out(false,null,$e->getMessage(),400,'REQUEST_FAILED');
}