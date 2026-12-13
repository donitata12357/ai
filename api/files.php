<?php
function repo_path(array $p): string {
    $owner=rawurlencode(need($p,'owner'));$repo=rawurlencode(need($p,'repo'));$branch=rawurlencode((string)($p['branch']??'main'));
    $path=safe_path((string)($p['path']??''));
    return "/repos/$owner/$repo/contents/".($path?implode('/',array_map('rawurlencode',explode('/',$path))):'')."?ref=$branch";
}
function files_list(array $p): array {
    try {
        $data=github_request('GET',repo_path($p));
        if(isset($data['type']))$data=[$data];
        $entries=array_map(fn($x)=>['name'=>$x['name'],'path'=>$x['path'],'type'=>$x['type']==='dir'?'dir':'file','size'=>$x['size']??null,'sha'=>$x['sha']??null],$data);
        usort($entries,fn($a,$b)=>($a['type']===$b['type'])?strcasecmp($a['name'],$b['name']):($a['type']==='dir'?-1:1));
        return ['entries'=>$entries,'empty_repo'=>false];
    } catch(RuntimeException $e) {
        $msg=strtolower($e->getMessage());
        if(str_contains($msg,'empty')||(str_contains($msg,'404')&&safe_path((string)($p['path']??''))===''))return ['entries'=>[],'empty_repo'=>true];
        throw $e;
    }
}
function files_read(array $p): array {
    $d=github_request('GET',repo_path($p));
    if(($d['type']??'')!=='file')throw new RuntimeException('Path bukan file.');
    if(($d['size']??0)>500000)return ['content'=>null,'binary'=>true,'size'=>$d['size'],'sha'=>$d['sha']??null];
    $content=base64_decode(str_replace("\n",'',$d['content']??''),true);
    if($content===false)return ['content'=>null,'binary'=>true,'size'=>$d['size']??0,'sha'=>$d['sha']??null];
    if(!mb_check_encoding($content,'UTF-8'))return ['content'=>null,'binary'=>true,'size'=>strlen($content),'sha'=>$d['sha']??null];
    return ['content'=>$content,'binary'=>false,'size'=>strlen($content),'sha'=>$d['sha']??null];
}
function files_read_raw_bytes(string $owner,string $repo,string $branch,string $path): string {
    $d=github_request('GET',repo_path(['owner'=>$owner,'repo'=>$repo,'branch'=>$branch,'path'=>$path]));
    if(($d['type']??'')!=='file')throw new RuntimeException('Path bukan file: '.$path);
    if(($d['size']??0)>20*1024*1024)throw new RuntimeException('File melebihi batas 20 MB.');
    if(!empty($d['content'])){
        $raw=base64_decode(str_replace("\n",'',$d['content']),true);
        if($raw!==false)return $raw;
    }
    $sha=$d['sha']??'';
    if(!$sha)throw new RuntimeException('SHA blob tidak ditemukan untuk '.$path);
    $blob=github_request('GET','/repos/'.rawurlencode($owner).'/'.rawurlencode($repo).'/git/blobs/'.rawurlencode($sha));
    $raw=base64_decode(str_replace("\n",'',$blob['content']??''),true);
    if($raw===false)throw new RuntimeException('Gagal mendekode isi file '.$path);
    return $raw;
}
function files_download(array $p): array {
    $owner=need($p,'owner');$repo=need($p,'repo');$branch=(string)($p['branch']??'main');
    $path=safe_path(need($p,'path'));
    $raw=files_read_raw_bytes($owner,$repo,$branch,$path);
    return ['filename'=>basename($path),'size'=>strlen($raw),'base64'=>base64_encode($raw)];
}
function files_tree_blobs(string $owner,string $repo,string $branch,string $prefix=''): array {
    $o=rawurlencode($owner);$r=rawurlencode($repo);
    $b=implode('/',array_map('rawurlencode',explode('/',$branch)));
    try {
        $ref=github_request('GET',"/repos/$o/$r/git/ref/heads/$b");
        $commitSha=$ref['object']['sha']??'';
        if(!$commitSha)return [];
        $commit=github_request('GET',"/repos/$o/$r/git/commits/".rawurlencode($commitSha));
        $treeSha=$commit['tree']['sha']??'';
        if(!$treeSha)return [];
        $tree=github_request('GET',"/repos/$o/$r/git/trees/".rawurlencode($treeSha).'?recursive=1');
    } catch(RuntimeException $e) {
        $m=strtolower($e->getMessage());
        if(str_contains($m,'empty')||str_contains($m,'409')||str_contains($m,'404'))return [];
        throw $e;
    }
    $prefix=safe_path($prefix);
    $out=[];
    foreach($tree['tree']??[] as $item){
        if(($item['type']??'')!=='blob')continue;
        $ip=$item['path']??'';
        if($prefix===''||$ip===$prefix||str_starts_with($ip,$prefix.'/')){
            $out[]=['path'=>$ip,'sha'=>$item['sha']??'','size'=>$item['size']??0];
        }
    }
    return $out;
}