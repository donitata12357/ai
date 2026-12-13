<?php
require_once __DIR__.'/bootstrap.php';
require_login();require_csrf();
try {
    if(empty($_FILES['file']))throw new RuntimeException('File tidak tersedia.');
    $f=$_FILES['file'];if($f['error']!==UPLOAD_ERR_OK)throw new RuntimeException('Upload gagal.');
    if($f['size']>20*1024*1024)throw new RuntimeException('Ukuran file melebihi 20 MB.');
    $mode=(string)($_POST['mode']??'stage');
    if($mode==='zip_inspect'){
        $items=zip_inspect_file($f['tmp_name']);
        json_out(true,['items'=>$items],'Isi ZIP berhasil dibaca.');
    }
    if($mode==='zip_extract'){
        $id=(string)($_POST['workspace_id']??'');
        $destDir=safe_path((string)($_POST['dest_dir']??''));
        $res=zip_extract_to_stage($f['tmp_name'],$id,$destDir);
        json_out(true,$res,$res['extracted_files'].' file dari ZIP masuk staging.');
    }
    $id=(string)($_POST['workspace_id']??'');$path=safe_path((string)($_POST['path']??''));
    if(!$path)throw new RuntimeException('Path tidak tersedia.');
    $content=file_get_contents($f['tmp_name']);
    if($content===false)throw new RuntimeException('Gagal membaca file upload.');
    $result=stage_put(['workspace_id'=>$id,'path'=>$path,'content'=>$content],'add');
    json_out(true,$result,'Upload masuk staging.');
} catch(Throwable $e){json_out(false,null,$e->getMessage(),400,'UPLOAD_FAILED');}