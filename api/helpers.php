<?php
function json_out(bool $success, $data=null, string $message='', int $status=200, ?string $code=null): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    $out=['success'=>$success,'message'=>$message,'data'=>$data];
    if ($code) $out['error']=['code'=>$code];
    echo json_encode($out, JSON_UNESCAPED_SLASHES|JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}
function body_json(): array {
    $raw=file_get_contents('php://input');
    $d=json_decode($raw ?: '{}',true);
    return is_array($d)?$d:[];
}
function payload(): array { $b=body_json(); return is_array($b['payload']??null)?$b['payload']:[]; }
function need(array $p,string $key): string {
    $v=trim((string)($p[$key]??''));
    if ($v==='') throw new RuntimeException("Field $key wajib diisi.");
    return $v;
}
function safe_path(string $path): string {
    $path=str_replace('\\','/',$path);
    if (str_contains($path,"\0") || str_starts_with($path,'/') || preg_match('/(^|\/)\.\.?($|\/)/',$path)) throw new RuntimeException('Path tidak valid.');
    $parts=array_filter(explode('/',$path),fn($x)=>$x!=='');
    foreach($parts as $part) if (str_contains($part,':')) throw new RuntimeException('Path tidak valid.');
    return implode('/',$parts);
}
function private_file(string $name): string { return PRIVATE_DIR . '/' . $name; }
function read_json_file(string $file, array $default=[]): array {
    if (!is_file($file)) return $default;
    $d=json_decode((string)file_get_contents($file),true);
    return is_array($d)?$d:$default;
}
function write_json_file(string $file,array $data): void {
    $tmp=$file.'.tmp';
    if (file_put_contents($tmp,json_encode($data,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES),LOCK_EX)===false) throw new RuntimeException('Gagal menyimpan data.');
    chmod($tmp,0600);
    if (!rename($tmp,$file)) throw new RuntimeException('Gagal mengganti data.');
}
function random_id(string $prefix): string { return $prefix . bin2hex(random_bytes(8)); }
function app_config(): array { return read_json_file(private_file('app.json')); }
function save_app_config(array $cfg): void { write_json_file(private_file('app.json'),$cfg); }
function log_event(string $event,array $context=[]): void {
    unset($context['token'],$context['password'],$context['authorization']);
    @file_put_contents(LOG_DIR.'/app.log',date('c').' '.$event.' '.json_encode($context).PHP_EOL,FILE_APPEND|LOCK_EX);
}