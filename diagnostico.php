<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
ini_set('display_errors','0');
function fallo($text) { fwrite(STDERR, "$text\n"); exit(1); }
if (!is_file('config.php')) fallo('Falta config.php en la carpeta actual.');
if (!extension_loaded('pdo_mysql')) fallo('Falta la extensión pdo_mysql.');
require 'common.php';
try {
    $cfg = require 'config.php';
    foreach (['host','port','name','user','password'] as $k) {
        if (!is_array($cfg) || !array_key_exists($k,$cfg)) fallo("Falta la clave $k en config.php.");
    }
    if ($cfg['host']==='localhost') echo "localhost puede usar un socket e ignorar el puerto. Para MAMP prueba 127.0.0.1.\n";
    $pdo=connectDB($cfg);
    echo "Conexión correcta. Puerto MySQL ".$pdo->query('SELECT @@port')->fetchColumn()."\n";
    foreach (['records'=>'id,email,point,sheet,answers,created','admin'=>'id,hash,failed,blocked_until'] as $tabla=>$campos) {
        $pdo->query("SELECT $campos FROM $tabla LIMIT 0");
        echo "$tabla OK\n";
    }
} catch (PDOException $e) {
    $n=$e->errorInfo[1]??$e->getCode();
    fallo("MySQL $n. ".match((int)$n) {
        1045,1044=>'Revisa el usuario, la contraseña y los permisos de la base.',
        1049=>'No existe esa base en este servidor. Comprueba el nombre y el puerto.',
        2002,2003=>'Revisa que MySQL esté activo, el host y el puerto de MAMP.',
        1146=>"Falta la tabla $tabla. Importa schema.sql en la base seleccionada.",
        1054=>"Revisa las columnas de $tabla contra schema.sql.",
        default=>'Consulta el registro de PHP de MAMP.'
    });
} catch (ParseError $e) { fallo('Error de sintaxis en config.php, línea '.$e->getLine()); }
