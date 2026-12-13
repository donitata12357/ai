<?php
function github_request(string $method,string $path,?array $body=null): array {
    $cfg=app_config();
    if (empty($cfg['token_enc'])) throw new RuntimeException('GitHub belum terhubung.');
    $token=decrypt_token($cfg['token_enc']);
    $url='https://api.github.com'.(str_starts_with($path,'/')?$path:'/'.$path);
    $ch=curl_init($url);
    $headers=['Accept: application/vnd.github+json','Authorization: Bearer '.$token,'X-GitHub-Api-Version: 2022-11-28','User-Agent: GitHub-File-Manager'];
    if ($body!==null) $headers[]='Content-Type: application/json';
    curl_setopt_array($ch,[CURLOPT_CUSTOMREQUEST=>$method,CURLOPT_RETURNTRANSFER=>true,CURLOPT_HTTPHEADER=>$headers,CURLOPT_CONNECTTIMEOUT=>15,CURLOPT_TIMEOUT=>60,CURLOPT_FOLLOWLOCATION=>false]);
    if ($body!==null) curl_setopt($ch,CURLOPT_POSTFIELDS,json_encode($body,JSON_UNESCAPED_SLASHES));
    $raw=curl_exec($ch); $status=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE); $err=curl_error($ch); curl_close($ch);
    if ($raw===false) throw new RuntimeException('Koneksi GitHub gagal: '.$err);
    $data=json_decode($raw,true);
    if ($status<200||$status>=300) {
        $msg=is_array($data)?($data['message']??'GitHub API error'):'GitHub API error';
        throw new RuntimeException("GitHub HTTP $status: $msg");
    }
    return is_array($data)?$data:[];
}
function github_raw(string $method,string $path,?array $body=null): array { return github_request($method,$path,$body); }