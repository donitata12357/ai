<?php
function commit_preview(array $p): array {
    [$dir,$w,$changes]=workspace_get(need($p,'workspace_id'));
    $summary=[];foreach($changes as $c)$summary[]=(strtoupper($c['operation'][0]).' '.$c['path']);
    return ['files_changed'=>count($changes),'summary'=>$summary,'base_commit'=>$w['base_commit']??null];
}
function commit_execute_empty_repo(string $dir,array $w,array $changes,string $message): array {
    $owner=rawurlencode($w['owner']);$repo=rawurlencode($w['repo']);$branch=$w['branch'];
    $adds=array_values(array_filter($changes,fn($c)=>$c['operation']!=='delete'));
    if(!$adds)throw new RuntimeException('Repository kosong memerlukan minimal 1 file baru untuk commit awal.');
    $first=array_shift($adds);
    $firstPath=safe_path($first['path']);
    $firstContent=file_get_contents($dir.'/content/'.$first['content_ref']);
    if($firstContent===false)throw new RuntimeException('File staging tidak ditemukan.');
    $encodedFirst=implode('/',array_map('rawurlencode',explode('/',$firstPath)));
    $init=github_request('PUT',"/repos/$owner/$repo/contents/$encodedFirst",['message'=>$message,'content'=>base64_encode($firstContent),'branch'=>$branch]);
    $commitSha=$init['commit']['sha']??'';
    $treeSha=$init['commit']['tree']['sha']??'';
    if(!$commitSha||!$treeSha)throw new RuntimeException('Gagal menginisialisasi commit pertama.');
    $total=1;
    if($adds){
        $tree=[];
        foreach($adds as $c){
            $path=safe_path($c['path']);
            $content=file_get_contents($dir.'/content/'.$c['content_ref']);
            if($content===false)throw new RuntimeException('File staging tidak ditemukan.');
            $blob=github_request('POST',"/repos/$owner/$repo/git/blobs",['content'=>base64_encode($content),'encoding'=>'base64']);
            $tree[]=['path'=>$path,'mode'=>'100644','type'=>'blob','sha'=>$blob['sha']];
            $total++;
        }
        $newTree=github_request('POST',"/repos/$owner/$repo/git/trees",['base_tree'=>$treeSha,'tree'=>$tree]);
        $commit=github_request('POST',"/repos/$owner/$repo/git/commits",['message'=>$message,'tree'=>$newTree['sha'],'parents'=>[$commitSha]]);
        $bEnc=implode('/',array_map('rawurlencode',explode('/',$branch)));
        github_request('PATCH',"/repos/$owner/$repo/git/refs/heads/$bEnc",['sha'=>$commit['sha'],'force'=>false]);
        $commitSha=$commit['sha'];
    }
    $w['status']='completed';$w['completed_at']=date('c');$w['result_commit']=$commitSha;write_json_file($dir.'/workspace.json',$w);
    return ['status'=>'completed','commit_sha'=>$commitSha,'files_changed'=>$total,'branch'=>$branch];
}
function commit_execute(array $p): array {
    $id=need($p,'workspace_id');[$dir,$w,$changes]=workspace_get($id);
    if(($w['status']??'')!=='staging')throw new RuntimeException('Workspace sudah selesai atau tidak aktif.');
    if(!$changes)throw new RuntimeException('Tidak ada perubahan untuk di-commit.');
    $message=trim((string)($p['message']??''));
    if(strlen($message)<3)throw new RuntimeException('Pesan commit minimal 3 karakter.');
    $dedup=[];
    foreach($changes as $c)$dedup[safe_path($c['path'])]=$c;
    $changes=array_values($dedup);
    if(!empty($w['empty_repo'])||empty($w['base_commit'])){
        return commit_execute_empty_repo($dir,$w,$changes,$message);
    }
    $owner=rawurlencode($w['owner']);$repo=rawurlencode($w['repo']);
    $branch=implode('/',array_map('rawurlencode',explode('/',$w['branch'])));
    $ref=github_request('GET',"/repos/$owner/$repo/git/ref/heads/$branch");
    if(($ref['object']['sha']??'')!==$w['base_commit'])throw new RuntimeException('Branch berubah sejak staging dibuat. Buat workspace baru dan tinjau ulang perubahan.');
    $base=github_request('GET',"/repos/$owner/$repo/git/commits/".rawurlencode($w['base_commit']));
    $baseTree=github_request('GET',"/repos/$owner/$repo/git/trees/".rawurlencode($base['tree']['sha']).'?recursive=1');
    $basePaths=[];
    foreach($baseTree['tree']??[] as $item){if(($item['type']??'')==='blob')$basePaths[$item['path']]=true;}
    $tree=[];
    foreach($changes as $c){
        $path=safe_path($c['path']);
        if($c['operation']==='delete'){
            if(isset($basePaths[$path]))$tree[]=['path'=>$path,'mode'=>'100644','type'=>'blob','sha'=>null];
            continue;
        }
        if(empty($c['content_ref']))throw new RuntimeException('Konten staging hilang untuk '.$path);
        $content=file_get_contents($dir.'/content/'.$c['content_ref']);
        if($content===false)throw new RuntimeException('File staging tidak ditemukan.');
        $blob=github_request('POST',"/repos/$owner/$repo/git/blobs",['content'=>base64_encode($content),'encoding'=>'base64']);
        $tree[]=['path'=>$path,'mode'=>'100644','type'=>'blob','sha'=>$blob['sha']];
    }
    if(!$tree)throw new RuntimeException('Tidak ada perubahan efektif terhadap repository.');
    $newTree=github_request('POST',"/repos/$owner/$repo/git/trees",['base_tree'=>$base['tree']['sha'],'tree'=>$tree]);
    $commit=github_request('POST',"/repos/$owner/$repo/git/commits",['message'=>$message,'tree'=>$newTree['sha'],'parents'=>[$w['base_commit']]]);
    github_request('PATCH',"/repos/$owner/$repo/git/refs/heads/$branch",['sha'=>$commit['sha'],'force'=>false]);
    $w['status']='completed';$w['completed_at']=date('c');$w['result_commit']=$commit['sha'];write_json_file($dir.'/workspace.json',$w);
    return ['status'=>'completed','commit_sha'=>$commit['sha'],'files_changed'=>count($tree),'branch'=>$w['branch']];
}