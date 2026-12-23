<?php
require 'common.php';
if (PHP_SAPI!=='cli') exit;
$password=rtrim(fgets(STDIN),"\r\n");
if (strlen($password)<12 || strlen($password)>72) {fwrite(STDERR,"Usa entre 12 y 72 bytes.\n"); exit(1);}
$hash=password_hash($password,PASSWORD_DEFAULT);
queryDB('REPLACE INTO admin (id,hash) VALUES (1,?)',$hash);
echo "Contraseña actualizada.\n";
