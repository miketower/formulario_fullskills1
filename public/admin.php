<?php
require __DIR__.'/../common.php';
$admin=queryDB('SELECT hash,blocked_until > NOW() AS locked FROM admin WHERE id=1')->fetch();
if (!$admin && is_file(__DIR__.'/../config.php')) {
    $config = require __DIR__.'/../config.php';
    $initial = $config['initial_admin'] ?? '';
    if (is_string($initial) && strlen($initial)>=12 && strlen($initial)<=72) {
        queryDB('INSERT IGNORE INTO admin (id,hash) VALUES (1,?)',password_hash($initial,PASSWORD_DEFAULT));
        $admin=queryDB('SELECT hash,blocked_until > NOW() AS locked FROM admin WHERE id=1')->fetch();
    }
    unset($config, $initial);
}
if ($post && isset($_POST['logout'])) {
    $_SESSION=[];
    session_destroy();
    redirect('./');
}
if ($post && isset($_POST['password'])) {
    if ($admin && !$admin['locked'] && is_string($_POST['password']) && password_verify($_POST['password'],$admin['hash'])) {
        queryDB('UPDATE admin SET failed=0, blocked_until=NULL WHERE id=1');
        session_regenerate_id(true);
        $_SESSION=['admin'=>$admin['hash'],'last'=>time()];
        redirect('./admin.php');
    }
    if ($admin && !$admin['locked']) {
        queryDB('UPDATE admin SET blocked_until=IF(failed>=4,NOW()+INTERVAL 5 MINUTE,NULL),failed=MOD(failed+1,5) WHERE id=1');
    }
    $error='No se pudo iniciar sesión. Tras cinco intentos, espera cinco minutos.';
}
page('Administración');
if (!$admin || ($_SESSION['admin']??'')!==$admin['hash'] || time()-($_SESSION['last']??0)>1800): ?>
<form method="post" class="panel narrow"><small>FULL SKILLS</small><h1>Administración</h1>
<input type="hidden" name="token" value="<?=$token?>">
<label>Contraseña<input type="password" autocomplete="current-password" name="password" required></label>
<p role="alert"><?=h($error??'')?></p><button class="primary">Iniciar sesión →</button></form></main></body></html>
<?php exit; endif;
$_SESSION['last']=time();
?>
<div class="hero row"><div><small>ADMINISTRACIÓN</small><h1>Registros</h1></div>
<form method="post"><input type="hidden" name="token" value="<?=$token?>"><button name="logout">Cerrar sesión</button></form></div>
<?php if (isset($_GET['id'])):
$r=queryDB('SELECT * FROM records WHERE id=?',(int)$_GET['id'])->fetch();
?>
<a class="btn" href="./admin.php">← Todos los registros</a>
<?php if (!$r) exit('<p>Registro inexistente.</p>');
$data=json_decode($r['answers'],true);
$f=$forms[$r['sheet']];
?>
<article class="panel"><small>#<?=$r['id']?> · <?=h($f['name'])?></small>
<h2><?=h($r['point'])?></h2><p><?=h($r['email'])?> · <?=$r['created']?> UTC</p>
<?php foreach ($f['sections'] as $i=>$s): ?>
<details><summary><?=($r['sheet']==7?'Colaborador '.($i+1).' · ':'').h($s['title'])?></summary>
<?php
$groups=$s['groups'];
if ($r['sheet']!=7 && isset(ROW_LABELS[$i])) {
    $entries=dynamicRows($i,$groups);
    // Las competencias anteriores conservan el tipo en el título original.
    if ($i===8) $entries=array_merge($groups,$entries);
    $groups=array_filter($entries,fn($g)=>array_intersect_key($data,$g['fields']));
}
foreach ($groups as $g): ?>
<?php if ($g['title']!==''): ?><h3><?=h($g['title'])?></h3><?php endif?>
<dl class="grid"><?php foreach ($g['fields'] as $k=>$label): ?>
<div><dt><?=h($label)?></dt><dd><?=h($data[$k]??'—')?></dd></div>
<?php endforeach?></dl>
<?php endforeach?></details>
<?php endforeach?></article>
<?php else:
$q=is_string($_GET['q']??null)?trim($_GET['q']):'';
$p=max(1,min(1000000,(int)($_GET['page']??1)));
$rows=queryDB('SELECT id,email,point,sheet,created FROM records WHERE LOCATE(?,email)>0 OR LOCATE(?,point)>0 ORDER BY id DESC LIMIT 26 OFFSET ?', $q,$q,25*($p-1))->fetchAll();
?>
<div class="panel">
<form class="row search"><input type="search" name="q" placeholder="Buscar por correo o punto" aria-label="Buscar por correo o punto" value="<?=h($q)?>"><button class="primary">Buscar</button></form>
<?php if (!$rows): ?><p>Sin registros para mostrar.</p><?php endif?>
<?php foreach(array_slice($rows,0,25) as $r): ?>
<a class="record" href="?id=<?=$r['id']?>"><div><strong><?=h($r['point'])?></strong><p><?=h($r['email'])?></p></div>
<div><?=h($forms[$r['sheet']]['name'])?><p><?=$r['created']?> UTC</p></div><span>Ver registro →</span></a>
<?php endforeach?>
<?php if ($p>1): ?><a class="btn" href="?q=<?=urlencode($q)?>&amp;page=<?=$p-1?>">← Anterior</a><?php endif?>
<?php if (count($rows)>25): ?><a class="btn" href="?q=<?=urlencode($q)?>&amp;page=<?=$p+1?>">Siguiente →</a><?php endif?>
</div>
<?php endif?></main></body></html>
