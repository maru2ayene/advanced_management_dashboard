<?php
require_once __DIR__.'/../config.php';require_login();$q=trim($_GET['q']??'');$results=[];
if($q!==''){ $like='%'.$q.'%';
 $spec=[['Users','users','full_name'],['Projects','projects','name'],['Tasks','tasks','title'],['Employees','employees','employee_code'],['Transactions','transactions','category']];
 foreach($spec as [$label,$table,$col]){try{$st=db()->prepare("SELECT id, `$col` AS label FROM `$table` WHERE `$col` LIKE ? ORDER BY id DESC LIMIT 15");$st->execute([$like]);foreach($st->fetchAll() as $r)$results[]=['type'=>$label,'id'=>$r['id'],'label'=>$r['label']];}catch(Throwable $e){}}
}
require __DIR__.'/../includes/header.php';?>
<div class="module-head"><div><p class="eyebrow">FIND ANYTHING</p><h1>Global search</h1><p>Search across users, projects, tasks, employees and transactions.</p></div></div><div class="panel"><form method="get" class="toolbar"><input name="q" value="<?=e($q)?>" placeholder="Type a name, project, task or category..." style="max-width:520px"><button class="btn primary">Search</button><?php if($q):?><a class="btn secondary" href="search.php">Clear</a><?php endif;?></form><?php if($q):?><h2><?=e(t('Results (%d)', count($results)))?></h2><?php foreach($results as $r):?><div class="activity-item"><span class="pill"><?=e($r['type'])?></span><b><?=e($r['label'])?></b><small>#<?=e($r['id'])?></small></div><?php endforeach;?><?php if(!$results):?><div class="empty-state">No matching records found.</div><?php endif;endif;?></div><?php require __DIR__.'/../includes/footer.php';?>
