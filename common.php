<?php
ini_set('display_errors','0');
set_exception_handler(function(Throwable $e) {
    error_log($e);
    if (PHP_SAPI==="cli") exit(1);
    http_response_code(500);
    exit('Servicio temporalmente no disponible. Vuelve a intentarlo.');
});
function connectDB(array $settings, bool $select = true): PDO {
    $dsn = "mysql:host={$settings['host']};port={$settings['port']};charset=utf8mb4";
    if ($select) $dsn .= ";dbname={$settings['name']}";
    $pdo = new PDO($dsn, $settings['user'], $settings['password'], [
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    $pdo->exec("SET time_zone = '+00:00'");
    return $pdo;
}

function db(): PDO {
    static $pdo;
    if ($pdo) return $pdo;
    if (is_file(__DIR__.'/config.php')) {
        $settings = require __DIR__.'/config.php';
        $pdo = connectDB($settings);
        if (!empty($settings['initial_admin'])) {
            initializeDB($pdo, $settings['initial_admin']);
        }
    } else {
        // Compatibilidad con el entorno de desarrollo en la nube.
        $pdo = connectDB(['host'=>'db','port'=>3306,'name'=>'fullskills',
            'user'=>'forms','password'=>getenv('DB_PASSWORD')]);
    }
    return $pdo;
}

function initializeDB(PDO $pdo, string $password): void {
    if (strlen($password)<12 || strlen($password)>72) {
        exit('La contraseña inicial de administración debe tener entre 12 y 72 bytes.');
    }
    try {
        if ($pdo->query('SELECT id FROM admin WHERE id=1')->fetchColumn()) return;
    } catch (PDOException $e) {
        if ($e->getCode() !== '42S02') throw $e;
    }
    foreach (explode(';',file_get_contents(__DIR__.'/schema.sql')) as $sql) {
        if (trim($sql)!=='') $pdo->exec($sql);
    }
    $pdo->prepare('INSERT INTO admin (id,hash) VALUES (1,?)')
        ->execute([password_hash($password,PASSWORD_DEFAULT)]);
}
function queryDB($sql, ...$args) {
    $q=db()->prepare($sql);
    $q->execute($args);
    return $q;
}
function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); }
function redirect($url) { header("Location: $url", true,303); exit; }
if (PHP_SAPI==='cli') return;
session_name('FS'.substr(hash('sha256',__DIR__),0,16));
session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax','use_strict_mode'=>true,'cookie_secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off']);
header("Content-Security-Policy: default-src 'self'; frame-ancestors 'none'; base-uri 'none'; form-action 'self'");
header('Cache-Control: no-store');
$token=$_SESSION['token']??=bin2hex(random_bytes(32));
$post=$_SERVER['REQUEST_METHOD']==='POST';
if ($post && ($token!==($_POST['token']??null))) {
    http_response_code(403); exit('Sesión vencida. Actualiza la página.');
}
if (!extension_loaded('pdo_mysql')) exit('Activa pdo_mysql en PHP.');
if (!is_file(__DIR__.'/config.php') && !getenv('DB_PASSWORD')) {
    if (str_starts_with(__DIR__, '/Applications/MAMP/htdocs/')
        && in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1','::1'], true)
        && in_array($_SERVER['SERVER_NAME'], ['localhost','127.0.0.1','::1','[::1]'], true)) {
        require __DIR__.'/install.php';
        exit;
    }
    http_response_code(503);
    exit('Falta configurar Full Skills. Revisa config.php y las instrucciones de instalación.');
}
if (is_file(__DIR__.'/config.php')) db();
$forms=json_decode(file_get_contents(__DIR__.'/forms.json'),true,512,JSON_THROW_ON_ERROR);
function page($title) {
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=h($title)?> · Full Skills</title><link rel="stylesheet" href="./style.css"><script src="./app.js" defer></script></head>
<body><header><div class="wrap row"><a href="./" class="logo" aria-label="Full Skills"><svg viewBox="0 0 100 100" aria-hidden="true"><path fill="#fff" d="M72 27Q72 22 82 22H98V85Q98 97 84 97H77V40H74Z"/><circle fill="white" cx="85" cy="10" r="8"/><path fill="#dfb851" d="M2 86Q35 69 55 32L46 30 67 16 74 40 64 36Q42 74 2 86M9 98V92Q9 86 15 86H25V98Z"/><path fill="#bc902c" d="M29 98V82L46 69V98Z"/><path fill="#95772e" d="M50 98V64L65 44H72V98Z"/></svg><b>FULL<br>SKILLS</b></a>
<a class="admin" href="./admin.php"><svg width="16" height="16" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="1.7"><rect x="4" y="10" width="16" height="12" rx="3"/><path d="M7 10V7a5 5 0 0 1 10 0v3M12 15v3"/></svg>Administración</a></div></header><main class="wrap">
<?php }
