<?php
function stage_unlink_blob(string $dir,?string $ref): void {
    if($ref&&is_file($dir.'/content/'.$ref))@unlink($dir.'/content/'.$ref);
}
function stage_put(array $p,string $operation='add'): array {
    $id=need($p,'workspace_id');[$dir,$w,$changes]=workspace_get($id);
    if(($w['status']??'')!=='staging')throw new RuntimeException('Workspace tidak dalam status staging.');
    $path=safe_path(need($p,'path'));if($path==='')throw new RuntimeException('Path wajib diisi.');
    $content=(string)($p['content']??'');
    if(strlen($content)>20*1024*1024)throw new RuntimeException('Konten melebihi batas 20 MB.');
    $ref=null;
    if($operation!=='delete'){$ref=random_id('blob_');$file=$dir.'/content/'.$ref;file_put_contents($file,$content,LOCK_EX);chmod($file,0600);}
    $found=false;
    foreach($changes as &$c){
        if($c['path']===$path){
            stage_unlink_blob($dir,$c['content_ref']??null);
            $c=['change_id'=>$c['change_id'],'operation'=>$operation,'path'=>$path,'content_ref'=>$ref,'type'=>'file'];
            $found=true;break;
        }
    }unset($c);
    if(!$found)$changes[]=['change_id'=>random_id('chg_'),'operation'=>$operation,'path'=>$path,'content_ref'=>$ref,'type'=>'file'];
    write_json_file($dir.'/manifest.json',$changes);
    return ['changes'=>$changes];
}
function stage_set_delete_path(string $dir,array &$changes,string $path): void {
    foreach($changes as &$c){
        if($c['path']===$path){
            stage_unlink_blob($dir,$c['content_ref']??null);
            $c=['change_id'=>$c['change_id'],'operation'=>'delete','path'=>$path,'content_ref'=>null,'type'=>'file'];
            return;
        }
    }unset($c);
    $changes[]=['change_id'=>random_id('chg_'),'operation'=>'delete','path'=>$path,'content_ref'=>null,'type'=>'file'];
}
function stage_delete(array $p): array {
    $id=need($p,'workspace_id');[$dir,$w,$changes]=workspace_get($id);
    if(($w['status']??'')!=='staging')throw new RuntimeException('Workspace tidak dalam status staging.');
    $path=safe_path(need($p,'path'));if($path==='')throw new RuntimeException('Path wajib diisi.');
    $itemType=(string)($p['item_type']??'file');
    if($itemType==='dir'){
        $remaining=[];
        foreach($changes as $c){
            if($c['path']===$path||str_starts_with($c['path'],$path.'/')){
                if($c['operation']==='delete')$remaining[]=$c;
                else stage_unlink_blob($dir,$c['content_ref']??null);
            } else $remaining[]=$c;
        }
        $changes=$remaining;
        if(empty($w['empty_repo'])){
            foreach(files_tree_blobs($w['owner'],$w['repo'],$w['branch'],$path) as $b){
                stage_set_delete_path($dir,$changes,$b['path']);
            }
        }
    } else {
        stage_set_delete_path($dir,$changes,$path);
    }
    write_json_file($dir.'/manifest.json',$changes);
    return ['changes'=>$changes];
}
function stage_transfer(array $p): array {
    $id=need($p,'workspace_id');[$dir,$w,$changes]=workspace_get($id);
    if(($w['status']??'')!=='staging')throw new RuntimeException('Workspace tidak dalam status staging.');
    $mode=(string)($p['mode']??'copy');
    if(!in_array($mode,['copy','move'],true))throw new RuntimeException('Mode transfer tidak valid.');
    $items=is_array($p['items']??null)?$p['items']:[];
    if(!$items)throw new RuntimeException('Tidak ada item untuk diproses.');
    $destDir=safe_path((string)($p['dest_dir']??''));
    $newName=trim((string)($p['new_name']??''));
    if($newName!==''){
        if(count($items)!==1)throw new RuntimeException('Rename hanya berlaku untuk 1 item.');
        if(str_contains($newName,'/')||str_contains($newName,'\\')||str_contains($newName,"\0")||$newName==='.'||$newName==='..')throw new RuntimeException('Nama baru tidak valid.');
    }
    $stagedMap=[];
    foreach($changes as $c)$stagedMap[$c['path']]=$c;
    $ops=[];
    foreach($items as $item){
        $srcPath=safe_path((string)($item['path']??''));
        $srcType=(string)($item['type']??'file');
        if($srcPath==='')continue;
        if($newName!==''){
            $parent=dirname($srcPath);
            $destBase=($parent==='.'||$parent==='')?$newName:($parent.'/'.$newName);
        } else {
            $baseName=basename($srcPath);
            $destBase=$destDir!==''?($destDir.'/'.$baseName):$baseName;
        }
        if($destBase===$srcPath)throw new RuntimeException('Lokasi tujuan sama dengan lokasi asal.');
        if($srcType==='dir'&&str_starts_with($destBase,$srcPath.'/'))throw new RuntimeException('Tidak dapat memindahkan atau menyalin folder ke dalam dirinya sendiri.');
        $srcFiles=[];
        if($srcType==='dir'){
            if(empty($w['empty_repo'])){
                foreach(files_tree_blobs($w['owner'],$w['repo'],$w['branch'],$srcPath) as $b){
                    if(isset($stagedMap[$b['path']])&&$stagedMap[$b['path']]['operation']==='delete')continue;
                    $srcFiles[$b['path']]=true;
                }
            }
            foreach($changes as $c){
                if($c['operation']!=='delete'&&($c['path']===$srcPath||str_starts_with($c['path'],$srcPath.'/'))) $srcFiles[$c['path']]=true;
            }
        } else {
            $srcFiles[$srcPath]=true;
        }
        foreach(array_keys($srcFiles) as $sf){
            $rel=substr($sf,strlen($srcPath));
            $target=$destBase.$rel;
            if(isset($stagedMap[$sf])&&$stagedMap[$sf]['operation']!=='delete'&&!empty($stagedMap[$sf]['content_ref'])){
                $raw=file_get_contents($dir.'/content/'.$stagedMap[$sf]['content_ref']);
                if($raw===false)throw new RuntimeException('Konten staging tidak terbaca untuk '.$sf);
            } else {
                $raw=files_read_raw_bytes($w['owner'],$w['repo'],$w['branch'],$sf);
            }
            $ops[]=['src'=>$sf,'dest'=>$target,'content'=>$raw];
        }
    }
    if(!$ops)throw new RuntimeException('Tidak ada file yang ditemukan untuk diproses.');
    foreach($ops as $op){
        stage_put(['workspace_id'=>$id,'path'=>$op['dest'],'content'=>$op['content']],'add');
        if($mode==='move'){
            [$dir,$w,$changes]=workspace_get($id);
            stage_set_delete_path($dir,$changes,$op['src']);
            write_json_file($dir.'/manifest.json',$changes);
        }
    }
    [$dir,$w,$changes]=workspace_get($id);
    return ['changes'=>$changes];
}
function stage_remove(array $p): array {
    [$dir,$w,$changes]=workspace_get(need($p,'workspace_id'));$cid=need($p,'change_id');
    $kept=[];
    foreach($changes as $c){
        if($c['change_id']===$cid){stage_unlink_blob($dir,$c['content_ref']??null);continue;}
        $kept[]=$c;
    }
    write_json_file($dir.'/manifest.json',$kept);return ['changes'=>$kept];
}
function stage_list(array $p): array {[$dir,$w,$changes]=workspace_get(need($p,'workspace_id'));return ['workspace'=>$w,'changes'=>$changes];}