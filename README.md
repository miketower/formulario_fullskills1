# Full Skills · Análisis organizacional

Usa PHP 8.2 o superior con PDO MySQL y sesiones, MySQL 8 o MariaDB 10.6+ y un navegador con JavaScript. El formulario incluye las ocho hojas en forms.json. No hace falta instalar Docker, Python ni Excel.

## Preparación a cargo del responsable del sitio

El cliente solo recibe el enlace del formulario. El sitio no crea bases ni tablas.

1. En MAMP inicia Apache y MySQL y crea la base `formulario_fullskills` en phpMyAdmin. En cPanel usa el asistente de bases de datos para crear la base y asignar un usuario. Conserva los prefijos de la cuenta.
2. Selecciona la base en phpMyAdmin, abre **Importar**, elige `schema.sql` y pulsa **Importar**. Verifica que existan `records` y `admin`. El SQL conserva las tablas existentes.
3. En MAMP coloca el proyecto en `/Applications/MAMP/htdocs/formulario_fullskills/`. Copia `config.mamp.php` como `config.php` y ajusta los valores si modificaste los predeterminados. Si ya tienes config.php con los datos correctos, consérvalo.
4. En cPanel usa HTTPS y una carpeta dedicada. Si es posible, apunta el dominio a la carpeta public y deja el resto fuera de la raíz web. Copia `config.example.php` como `config.php` junto a common.php y completa los datos del hosting. No subas config.php de MAMP, .git, .env ni respaldos. Si actualizas una versión previa elimina el anterior install.php.
5. En config.php define `initial_admin` con una contraseña propia de 12 a 72 bytes, distinta de la de MySQL. Abre Administración e inicia sesión. Luego deja `'initial_admin' => ''`. La contraseña queda guardada como hash. Una cuenta existente conserva su contraseña.
6. Prueba un envío antes de compartir el enlace. En MAMP abre http://localhost:8888/formulario_fullskills/ y para administración http://localhost:8888/formulario_fullskills/public/admin.php. En producción comparte la URL HTTPS de tu sitio.

Si el sitio está temporalmente fuera de servicio revisa el registro de PHP, la extensión pdo_mysql, config.php y la importación. La sesión administrativa caduca tras 30 minutos de inactividad. Cinco fallos consecutivos bloquean el acceso durante cinco minutos.

## Uso y comprobación

1. Elige una hoja, indica el correo y el punto, y responde los campos que correspondan. Puedes saltar entre secciones. Cambiar de hoja descarta el trabajo sin enviar.
2. En la última sección usa Guardar registro. Elige Registrar otro punto para reutilizar el correo o Finalizar para limpiarlo.
3. Guarda otro punto y busca el correo en Administración. Deberás ver dos registros diferentes con sus fechas UTC. Abre cada uno para consultar las respuestas por sección.

El correo agrupa envíos y no autentica clientes. El formulario público no permite leer registros. No hay autoguardado. Las firmas se capturan como texto y no constituyen firma digital.

## Correspondencia con el libro

Cada registro conserva la hoja y las respuestas por coordenada de celda. El formulario de cartera reúne los siete bloques de colaboradores. Cada descriptivo incluye sus catorce secciones. Las celdas con referencias rotas se capturan manualmente. Clave y Meta son etiquetas auxiliares para columnas sin título del bloque KPI. El código y el índice de nivel y las sumas porcentuales se muestran durante la captura. Introduce porcentajes en escala de 0 a 100.

Para regenerar forms.json desde la misma edición del Excel puedes usar Python con openpyxl y ejecutar python extract.py archivo.xlsx > forms.json. No reemplaces el esquema con una versión de coordenadas distintas sin migrar los registros anteriores.
