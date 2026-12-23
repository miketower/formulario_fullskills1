# Full Skills · Análisis organizacional

Usa PHP 8.2 o superior con PDO MySQL y sesiones, MySQL 8 o MariaDB 10.6+ y un navegador con JavaScript. El formulario incluye las ocho hojas en forms.json. No hace falta instalar Docker, Python ni Excel.

## MAMP en macOS

1. Coloca el proyecto en `/Applications/MAMP/htdocs/formulario_fullskills/`. El archivo index.php debe estar directamente en esa carpeta.
2. En MAMP selecciona PHP 8.2 o superior e inicia los servidores.
3. Abre http://localhost:8888/formulario_fullskills/ en la misma Mac. Sustituye 8888 por el puerto de Apache si lo cambiaste.
4. La primera vez se muestra el instalador. El puerto MySQL predeterminado es 8889. Deja vacía la contraseña MySQL si sigue siendo root. Elige una contraseña propia de administración y pulsa Instalar Full Skills.

El asistente crea config.php, la base fullskills y las tablas. Solo está disponible desde localhost en la ruta anterior. Con otro directorio, usuario o servidor, sigue la configuración manual de abajo y usa 127.0.0.1 como host para respetar el puerto de MAMP. El panel está en http://localhost:8888/formulario_fullskills/public/admin.php.

## cPanel sin terminal

1. Activa HTTPS y PHP 8.2 o superior con pdo_mysql. Crea una base de datos vacía y un usuario en el Asistente de bases de datos MySQL. Asigna ese usuario a esa base con todos los permisos. Anota los nombres completos con el prefijo de tu cuenta.
2. En Administrador de archivos extrae el ZIP de distribución en una carpeta dedicada como public_html/formulario_fullskills. También puedes usar la raíz de un dominio vacío. No sobrescribas el .htaccess de un sitio existente. Si lo permite tu hosting, configura la raíz del dominio directamente en la carpeta public del proyecto y deja los demás archivos fuera de la zona pública.
3. Copia config.example.php como config.php junto a common.php. Edita host (normalmente localhost), port (3306), name, user, password e initial_admin. Esta última es una contraseña nueva de administración de 12 a 72 bytes. Usa una distinta de la de MySQL. En cadenas PHP entre comillas simples escapa los apóstrofos y barras inversas con una barra inversa.
4. Abre el sitio por HTTPS. La primera visita crea las tablas automáticamente. Entra en Administración y después deja el valor de initial_admin vacío en config.php, como en la plantilla. La contraseña se conserva como hash en la base. Cambiar initial_admin no sustituye una contraseña existente.
5. No subas config.php de MAMP, .git, .env ni copias de seguridad. Al actualizar conserva el config.php del hosting y respalda la base. Si aparece un error de conexión revisa host, prefijos, permisos y el registro de errores de cPanel.

La sesión administrativa expira tras 30 minutos de inactividad. Cinco fallos consecutivos bloquean el acceso durante cinco minutos.

## Uso y comprobación

1. Elige una hoja, indica el correo y el punto, y responde los campos que correspondan. Puedes saltar entre secciones. Cambiar de hoja descarta el trabajo sin enviar.
2. En la última sección usa Guardar registro. Elige Registrar otro punto para reutilizar el correo o Finalizar para limpiarlo.
3. Guarda otro punto y busca el correo en Administración. Deberás ver dos registros diferentes con sus fechas UTC. Abre cada uno para consultar las respuestas por sección.

El correo agrupa envíos y no autentica clientes. El formulario público no permite leer registros. No hay autoguardado. Las firmas se capturan como texto y no constituyen firma digital.

## Correspondencia con el libro

Cada registro conserva la hoja y las respuestas por coordenada de celda. El formulario de cartera reúne los siete bloques de colaboradores. Cada descriptivo incluye sus catorce secciones. Las celdas con referencias rotas se capturan manualmente. Clave y Meta son etiquetas auxiliares para columnas sin título del bloque KPI. El código y el índice de nivel y las sumas porcentuales se muestran durante la captura. Introduce porcentajes en escala de 0 a 100.

Para regenerar forms.json desde la misma edición del Excel puedes usar Python con openpyxl y ejecutar python extract.py archivo.xlsx > forms.json. No reemplaces el esquema con una versión de coordenadas distintas sin migrar los registros anteriores.
