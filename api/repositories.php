<?php
function repositories_list(): array {
    $all=[];$page=1;
    do {
        $items=github_request('GET',"/user/repos?visibility=all&affiliation=owner,collaborator,organization_member&per_page=100&page=$page");
        foreach($items as $r)$all[]=$r;
        $page++;
    } while(count($items)===100 && $page<=20);
    return ['repositories'=>$all];
}
function repositories_create(array $p): array {
    $name=need($p,'name');
    if(!preg_match('/^[A-Za-z0-9._-]{1,100}$/',$name))throw new RuntimeException('Nama repository tidak valid.');
    return github_request('POST','/user/repos',['name'=>$name,'description'=>(string)($p['description']??''),'private'=>false,'auto_init'=>(bool)($p['auto_init']??true)]);
}
function repositories_delete(array $p): array {
    $owner=rawurlencode(need($p,'owner'));$repo=rawurlencode(need($p,'repo'));
    github_request('DELETE',"/repos/$owner/$repo");
    log_event('repo_deleted',['owner'=>$p['owner'],'repo'=>$p['repo']]);
    return ['deleted'=>true];
}
function repositories_branches(array $p): array {
    $owner=rawurlencode(need($p,'owner'));$repo=rawurlencode(need($p,'repo'));
    try {
        $all=[];$page=1;
        do {
            $items=github_request('GET',"/repos/$owner/$repo/branches?per_page=100&page=$page");
            foreach($items as $b)$all[]=$b;
            $page++;
        } while(count($items)===100 && $page<=10);
        return ['branches'=>$all];
    } catch(RuntimeException $e) {
        if(str_contains($e->getMessage(),'404')||str_contains(strtolower($e->getMessage()),'empty'))return ['branches'=>[]];
        throw $e;
    }
}
function repositories_branch_create(array $p): array {
    $owner=rawurlencode(need($p,'owner'));$repo=rawurlencode(need($p,'repo'));
    $from=need($p,'from_branch');$newBranch=need($p,'new_branch');
    if(str_contains($newBranch,'..')||preg_match('/[\s~^:?*\[\\\\]/',$newBranch)||str_starts_with($newBranch,'/')||str_ends_with($newBranch,'/'))throw new RuntimeException('Nama branch tidak valid.');
    $ref=github_request('GET',"/repos/$owner/$repo/git/ref/heads/".implode('/',array_map('rawurlencode',explode('/',$from))));
    $sha=$ref['object']['sha']??'';
    if(!$sha)throw new RuntimeException('Commit dasar branch tidak ditemukan.');
    $res=github_request('POST',"/repos/$owner/$repo/git/refs",['ref'=>'refs/heads/'.$newBranch,'sha'=>$sha]);
    return ['branch'=>$newBranch,'ref'=>$res];
}