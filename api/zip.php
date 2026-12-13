<?php
function zip_require(): void { if(!class_exists('ZipArchive'))throw new RuntimeException('PHP ZipArchive tidak tersedia pada hosting.'); }
function zip_inspect_file(string $file): array {
    zip_require();$z=new ZipArchive();if($z->open($file)!==true)throw new RuntimeException('ZIP tidak valid.');
    $items=[];
    for($i=0;$i<$z->numFiles;$i++){
        $s=$z->statIndex($i);$name=str_replace('\\','/',$s['name']);
        if(str_contains($name,"\0")||str_starts_with($name,'/')||preg_match('/(^|\/)\.\.?($|\/)/',$name)||str_contains($name,':')){$z->close();throw new RuntimeException('ZIP berisi path berbahaya.');}
        if(str_ends_with($name,'/'))continue;
        $items[]=['name'=>$name,'size'=>$s['size']];
    }
    $z->close();return $items;
}
function zip_extract_to_stage(string $zipFile,string $workspaceId,string $destDir=''): array {
    zip_require();$z=new ZipArchive();if($z->open($zipFile)!==true)throw new RuntimeException('ZIP tidak valid.');
    $destDir=safe_path($destDir);$count=0;$totalBytes=0;$maxFiles=200;$maxTotal=30*1024*1024;
    for($i=0;$i<$z->numFiles;$i++){
        $s=$z->statIndex($i);$name=str_replace('\\','/',$s['name']);
        if(str_ends_with($name,'/'))continue;
        $clean=safe_path($name);
        if($clean==='')continue;
        $count++;if($count>$maxFiles){$z->close();throw new RuntimeException('ZIP melebihi batas 200 file.');}
        $content=$z->getFromIndex($i);
        if($content===false){$z->close();throw new RuntimeException('Gagal membaca entri ZIP: '.$clean);}
        $totalBytes+=strlen($content);
        if($totalBytes>$maxTotal){$z->close();throw new RuntimeException('Total ukuran ekstrak ZIP melebihi 30 MB.');}
        $target=$destDir!==''?($destDir.'/'.$clean):$clean;
        stage_put(['workspace_id'=>$workspaceId,'path'=>$target,'content'=>$content],'add');
    }
    $z->close();
    if($count===0)throw new RuntimeException('ZIP tidak berisi file.');
    $ws=workspace_get($workspaceId);
    return ['extracted_files'=>$count,'changes'=>$ws[2]];
}
function zip_inspect_repo(array $p): array {
    $raw=files_read_raw_bytes(need($p,'owner'),need($p,'repo'),(string)($p['branch']??'main'),safe_path(need($p,'path')));
    $tmp=tempnam(CACHE_DIR,'zip_');
    if($tmp===false)throw new RuntimeException('Gagal membuat file sementara.');
    file_put_contents($tmp,$raw);
    try {return ['items'=>zip_inspect_file($tmp)];}
    finally {@unlink($tmp);}
}
function zip_extract_repo(array $p): array {
    $id=need($p,'workspace_id');$ws=workspace_get($id);$w=$ws[1];
    $raw=files_read_raw_bytes($w['owner'],$w['repo'],$w['branch'],safe_path(need($p,'path')));
    $tmp=tempnam(CACHE_DIR,'zip_');
    if($tmp===false)throw new RuntimeException('Gagal membuat file sementara.');
    file_put_contents($tmp,$raw);
    try {return zip_extract_to_stage($tmp,$id,(string)($p['dest_dir']??''));}
    finally {@unlink($tmp);}
}
function zip_download(array $p): array {
    zip_require();
    $owner=need($p,'owner');$repo=need($p,'repo');$branch=(string)($p['branch']??'main');
    $paths=is_array($p['paths']??null)?$p['paths']:[];
    if(!$paths)$paths=[['path'=>'','type'=>'dir']];
    $files=[];
    foreach($paths as $item){
        $ip=safe_path((string)($item['path']??''));
        $it=(string)($item['type']??'file');
        if($it==='dir'){
            foreach(files_tree_blobs($owner,$repo,$branch,$ip) as $b)$files[$b['path']]=true;
        } elseif($ip!=='') {
            $files[$ip]=true;
        }
    }
    if(!$files)throw new RuntimeException('Tidak ada file untuk dikemas ke ZIP.');
    if(count($files)>200)throw new RuntimeException('Maksimal 200 file dalam satu unduhan ZIP.');
    $tmp=tempnam(CACHE_DIR,'dlz_');
    if($tmp===false)throw new RuntimeException('Gagal membuat arsip sementara.');
    $z=new ZipArchive();
    if($z->open($tmp,ZipArchive::CREATE|ZipArchive::OVERWRITE)!==true){@unlink($tmp);throw new RuntimeException('Tidak dapat membuat ZIP.');}
    $total=0;
    try {
        foreach(array_keys($files) as $fp){
            $raw=files_read_raw_bytes($owner,$repo,$branch,$fp);
            $total+=strlen($raw);
            if($total>25*1024*1024)throw new RuntimeException('Total ukuran ZIP melebihi 25 MB.');
            $z->addFromString($fp,$raw);
        }
        $z->close();
        $zipBytes=file_get_contents($tmp);
        if($zipBytes===false)throw new RuntimeException('Gagal membaca ZIP hasil.');
        $name=$repo.'-'.preg_replace('/[^A-Za-z0-9._-]/','_',$branch).'.zip';
        return ['filename'=>$name,'size'=>strlen($zipBytes),'base64'=>base64_encode($zipBytes)];
    } finally {
        @unlink($tmp);
    }
}