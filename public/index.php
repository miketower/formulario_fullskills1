<?php
require __DIR__.'/../common.php';
// Evita que el cliente llene el formulario si la tabla aún no está disponible.
if (!$post) queryDB('SELECT id FROM records LIMIT 0');
$id=$_GET['hoja']??'0';
if (!is_string($id) || !isset($forms[$id])) {http_response_code(404);exit;}
$form=$forms[$id];
$portfolio=$id==='7';
$sections=$form['sections'];
if (!$portfolio) {
    foreach (array_keys(ROW_LABELS) as $index) {
        $sections[$index]['groups']=dynamicRows($index,$sections[$index]['groups']);
    }
}
$email=$_SESSION['email']??'';
if ($post) {
    $email=$_POST['email']??'';
    $point=$_POST['point']??'';
    if (!is_string($email) || strlen($email)>254 || !filter_var($email,FILTER_VALIDATE_EMAIL)
        || !is_string($point) || !preg_match('/^(?=.*\S).{1,160}$/uD',$point)) {
        http_response_code(422);exit('Revisa el correo y el punto.');
    }
    $answers=[];
    foreach ($sections as $section) foreach ($section['groups'] as $group) {
        foreach ($group['fields'] as $key=>$label) {
            $v=$_POST['a'][$key]??'';
            if (!is_string($v) || strlen($v)>20000 || !preg_match('//u',$v)) {
                http_response_code(422);exit('Respuesta no válida.');
            }
            if (str_starts_with($key,'COMP') && $label==='Tipo' && $v!=='' && !in_array($v,COMPETENCE_TYPES,true)) {
                http_response_code(422);exit('Tipo de competencia no válido.');
            }
            if (trim($v)!=='') $answers[$key]=$v;
        }
    }
    if (!$answers) {http_response_code(422);exit('Completa al menos una respuesta.');}
    queryDB('INSERT INTO records (email,point,sheet,answers) VALUES (?,?,?,?)',$email,trim($point),$id,json_encode($answers,JSON_THROW_ON_ERROR));
    $_SESSION['email']=$email;
    $_SESSION['saved']=trim($point);
    redirect('./?hoja='.$id.'&guardado=1');
}
page('Análisis organizacional');
if (isset($_GET['guardado'],$_SESSION['saved'])) {
?>
<div class="panel narrow"><small>FULL SKILLS</small><h1>Registro guardado</h1><p><?=h($_SESSION['saved'])?> · <?=h($form['name'])?></p>
<a class="primary" href="./?hoja=<?=$id?>">Registrar otro punto →</a> <a class="btn" href="./?nuevo">Finalizar</a></div></main></body></html>
<?php unset($_SESSION['saved']);exit; }
if (isset($_GET['nuevo'])) {unset($_SESSION['email']);redirect('./');}
?>
<div class="hero row">
<div><small>FOR HUMAN CAPITAL</small><h1>Análisis organizacional</h1>
<p>Sistema Integral de Gestión del Talento · Metodología FULL SKILLS</p></div>
<label>Hoja de trabajo<select id="sheet"><?php foreach ($forms as $i=>$f): ?>
<option value="<?=$i?>" <?=($i==(int)$id?'selected':'')?>><?=h($f['name'])?></option><?php endforeach?></select></label>
</div>
<form method="post" id="survey" data-max-fields="<?=(int)ini_get('max_input_vars')?>" class="layout">
<input type="hidden" name="token" value="<?=$token?>">
<aside><div class="row"><strong>Secciones</strong><span id="count"></span></div><progress max="<?=count($sections)?>" value="1"></progress>
<nav><?php foreach ($sections as $i=>$s): ?>
<button type="button" data-step="<?=$i?>"><span><?=sprintf('%02d',$i+1)?></span><?= $portfolio?'Colaborador '.($i+1):h(explode(' (',explode('. ',$s['title'],2)[1])[0])?></button>
<?php endforeach?></nav></aside>
<div class="panel" id="workspace">
<div class="row meta"><small><?=h($form['title'])?></small><details><summary>CH-FOR-001</summary>
Código CH-FOR-001 · Revisión <?=$portfolio?1:2?> · Vigencia <?=$portfolio?'01/09/2026':'—'?></details></div>
<?php foreach($sections as $i=>$s): ?>
<section <?=$i?'hidden':''?>>
<h2><?=h($s['title'])?></h2>
<?php if (!$i): ?>
<div class="client grid">
<label>Correo del cliente <em>*</em><input type="email" name="email" maxlength="254" autocomplete="email" required value="<?=h($email)?>" placeholder="nombre@empresa.com"></label>
<label>Punto <em>*</em><input name="point" required pattern=".*\S.*" maxlength="160" placeholder="Ej. Sucursal Centro"></label>
<p>Usa el mismo correo para registrar varios puntos. Cada envío se guarda por separado.</p>
</div>
<?php endif;
if (!$portfolio && in_array($i,[1,7,8,9,11])): ?>
<p class="notice">Captura manual · El archivo de origen contiene referencias sin resolver (#REF!).</p>
<?php endif;
$dynamic = !$portfolio && isset(ROW_LABELS[$i]);
if ($dynamic):
    $keys=array_map(fn($group)=>array_keys($group['fields']),$s['groups']);
    if ($i===4 || $i===9): ?>
<div class="allocation">
<div class="row"><strong><?=$i===4?"Tiempo asignado":"Peso total de los KPI"?></strong><output class="total" aria-live="polite"></output></div>
<progress max="100" value="0" aria-label="<?=$i===4?"Tiempo asignado":"Peso total de los KPI"?>"></progress>
</div>
<?php endif?>
<div class="repeatable" data-label="<?=ROW_LABELS[$i]?>" data-keys="<?=h(json_encode($keys))?>">
<?php endif;
foreach ($dynamic ? [$s['groups'][0]] : $s['groups'] as $g): ?>
<?php if ($dynamic): ?>
<div class="entry">
<div class="row"><strong><?=ucfirst(ROW_LABELS[$i])?> <span>1</span></strong><button type="button" class="remove" hidden>Quitar fila</button></div>
<?php else: ?>
<?php if ($g['title']!==''): ?><h3><?=h($g['title'])?></h3><?php endif?>
<?php endif?>
<div class="grid">
<?php foreach ($g['fields'] as $key=>$label):
$long=!$portfolio && (in_array($i,[2,5,7,10,11]) || in_array($label,['Descripción del cambio','Responsabilidad: qué hace + para qué','Conducta observable esperada']));
$hint=match(true) {
    $label==='% tiempo'||$label==='Peso'=>'0 %',
    $label==='Nivel organizacional'=>'Ej. N3',
    $label==='Firma:'=>'Escribe tu nombre',
    $label==='Indicador (KPI)'=>'Clave no válida',
    str_contains($g['title'],'Técnica')=>['C'=>'Seleccione un área','E'=>'0','F'=>'No aplica para el nivel.'][$key[0]],
    default=>''
};
?>
<label <?=$long?'class="wide"':''?>><?=h($label)?>
<?php if ($dynamic && $i===8 && $label==='Tipo'): ?>
<select name="a[<?=$key?>]"><option value="">Selecciona un tipo</option>
<?php foreach (COMPETENCE_TYPES as $type): ?><option><?=h($type)?></option><?php endforeach?>
</select>
<?php elseif ($long): ?><textarea name="a[<?=$key?>]" maxlength="4000" rows="<?=$i===2?7:2?>" placeholder="<?=h($hint)?>"></textarea>
<?php else: ?><input name="a[<?=$key?>]" maxlength="1000" placeholder="<?=h($hint)?>" <?=str_starts_with($label,'Fecha')?'type="date"':''?> <?=$hint==='0 %'?'class="percent" inputmode="decimal"':''?>>
<?php endif?></label>
<?php endforeach?></div>
<?php if ($dynamic): ?></div><?php endif?>
<?php endforeach;
if ($dynamic): ?>
</div>
<button type="button" class="add-row">+ Agregar <?=ROW_LABELS[$i]?></button>
<?php elseif (!$portfolio && !$i): ?><h3>Campos de apoyo para los cálculos.</h3><p>Código de nivel <output id="code"></output> · Índice de nivel (1-5) <output id="level"></output></p>
<?php endif?>
</section>
<?php endforeach?>
<div class="actions row"><button type="button" id="prev">← Anterior</button><button type="button" id="next" class="primary">Siguiente →</button>
<button class="primary" id="save" hidden>Guardar registro ✓</button></div>
<p id="error" role="alert"></p>
</div></form>
<footer>Full Skills · FOR HUMAN CAPITAL</footer></main></body></html>
