<?php
function workspace_dir(string $id): string {
    if(!preg_match('/^ws_[a-f0-9]{16}$/',$id))throw new RuntimeException('Workspace ID tidak valid.');
    return STAGING_DIR.'/'.hash('sha256',session_id()).'/'.$id;
}
function workspace_rmdir(string $dir): void {
    if(!is_dir($dir))return;
    $it=new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir,FilesystemIterator::SKIP_DOTS),RecursiveIteratorIterator::CHILD_FIRST);
    foreach($it as $f){$f->isDir()?@rmdir($f->getPathname()):@unlink($f->getPathname());}
    @rmdir($dir);
}
function workspace_cleanup_expired(int $maxAgeSeconds=604800): void {
    $now=time();
    foreach(glob(STAGING_DIR.'/*/ws_*')?:[] as $d){
        $w=read_json_file($d.'/workspace.json');
        $ts=!empty($w['created_at'])?strtotime($w['created_at']):@filemtime($d);
        if($ts&&($now-$ts)>$maxAgeSeconds)workspace_rmdir($d);
    }
}
function workspace_create(array $p): array {
    workspace_cleanup_expired();
    $owner=need($p,'owner');$repo=need($p,'repo');$branch=need($p,'branch');
    $baseCommit=null;$emptyRepo=false;
    try {
        $ref=github_request('GET','/repos/'.rawurlencode($owner).'/'.rawurlencode($repo).'/git/ref/heads/'.implode('/',array_map('rawurlencode',explode('/',$branch))));
        $baseCommit=$ref['object']['sha']??null;
    } catch(RuntimeException $e) {
        $m=strtolower($e->getMessage());
        if(str_contains($m,'empty')||str_contains($m,'409')||str_contains($m,'404')){$emptyRepo=true;}
        else throw $e;
    }
    $id=random_id('ws_');$dir=workspace_dir($id);mkdir($dir,0700,true);mkdir($dir.'/content',0700,true);
    $w=['id'=>$id,'owner'=>$owner,'repo'=>$repo,'branch'=>$branch,'base_commit'=>$baseCommit,'empty_repo'=>$emptyRepo,'status'=>'staging','created_at'=>date('c')];
    write_json_file($dir.'/workspace.json',$w);write_json_file($dir.'/manifest.json',[]);
    return ['workspace'=>$w,'changes'=>[]];
}
function workspace_get(string $id): array {
    $dir=workspace_dir($id);$w=read_json_file($dir.'/workspace.json');
    if(!$w)throw new RuntimeException('Workspace tidak ditemukan.');
    return [$dir,$w,read_json_file($dir.'/manifest.json')];
}
function workspace_list(array $p): array {
    workspace_cleanup_expired();
    $root=STAGING_DIR.'/'.hash('sha256',session_id());$out=[];
    if(is_dir($root))foreach(glob($root.'/ws_*')?:[] as $d){
        $w=read_json_file($d.'/workspace.json');
        if($w&&($w['status']??'')==='staging'&&$w['owner']===$p['owner']&&$w['repo']===$p['repo']&&$w['branch']===$p['branch'])$out[]=$w;
    }
    if(!$out)return ['workspace'=>null,'changes'=>[]];
    usort($out,fn($a,$b)=>strcmp($b['created_at'],$a['created_at']));
    [$dir,$w,$changes]=workspace_get($out[0]['id']);
    return ['workspace'=>$w,'changes'=>$changes];
}
function workspace_discard(string $id): array {
    workspace_rmdir(workspace_dir($id));
    return ['discarded'=>true];
}