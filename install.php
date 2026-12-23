<?php
if (!isset($token)) { http_response_code(404); exit; }
$error = '';
if ($post) {
    $password = $_POST['admin'] ?? '';
    $port = filter_input(INPUT_POST,'port',FILTER_VALIDATE_INT);
    if (!$port || $port < 1 || $port > 65535) {
        $error = 'Revisa el puerto de MySQL.';
    } elseif (!is_string($password) || strlen($password)<12 || strlen($password)>72 || $password!==($_POST['confirm']??'')) {
        $error = 'Las contraseñas deben coincidir y tener entre 12 y 72 bytes.';
    } else {
        $settings = ['host'=>'127.0.0.1','port'=>$port,'name'=>'fullskills',
            'user'=>'root','password'=>$_POST['mysql'] ?: 'root'];
        try {
            $pdo = connectDB($settings,false);
            $pdo->exec('CREATE DATABASE IF NOT EXISTS fullskills CHARACTER SET utf8mb4');
            $pdo->exec('USE fullskills');
            initializeDB($pdo,$password);
            $file = fopen(__DIR__.'/config.php','x');
            if (!$file) {
                $error = 'No se pudo crear config.php. Revisa los permisos de la carpeta.';
            } else {
                fwrite($file,"<?php\nreturn ".var_export($settings,true).";\n");
                fclose($file);
                redirect('./');
            }
        } catch (PDOException $e) {
            $error = 'Revisa que MySQL esté encendido en MAMP, el puerto, la contraseña y los permisos.';
        }
    }
}
page('Instalación local');
?>
<form class="panel narrow" method="post">
<small>FULL SKILLS · MAMP</small><h1>Instalación local</h1>
<p>Se creará la base fullskills. Si ya existe, se conservan los registros y la contraseña de administración.</p>
<input type="hidden" name="token" value="<?=$token?>">
<label>Puerto MySQL de MAMP<input name="port" type="number" value="<?=h($port??8889)?>" required></label>
<label>Contraseña MySQL de root<input name="mysql" type="password" placeholder="Vacío para usar root" autocomplete="off"></label>
<h3>Administración</h3>
<label>Nueva contraseña (mínimo 12 caracteres)<input type="password" name="admin" minlength="12" required autocomplete="new-password"></label>
<label>Confirmar contraseña<input type="password" name="confirm" required autocomplete="new-password"></label>
<p role="alert"><?=h($error)?></p>
<button class="primary">Instalar Full Skills</button></form></main></body></html>
