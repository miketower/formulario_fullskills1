# Full Skills · Análisis organizacional

El proyecto incluye PHP 8.4 con PDO, MySQL 8.4 y las ocho hojas en forms.json. No necesitas Excel ni Python para ejecutar el sitio.

## Desarrollo local

Con Docker Compose v2, Bash y OpenSSL, desde la raíz del proyecto ejecuta

```sh
sh setup.sh
bash password.sh
```

El segundo comando define o cambia la contraseña de administración sin mostrarla en pantalla. Usa de 12 a 72 bytes. Hasta definirla, nadie puede entrar al panel. La sesión administrativa expira tras 30 minutos de inactividad. Cinco fallos consecutivos bloquean el acceso durante cinco minutos.

Abre el puerto local 8080. El formulario está en / y el panel en /admin.php. Se necesita JavaScript. El servidor integrado de PHP es para desarrollo. Para producción utiliza HTTPS y PHP-FPM, expón solo public/ y configura copias de seguridad y controles de acceso acordes con los datos de los clientes.

El instalador genera las claves de MySQL en .env y conserva las tablas existentes. Mantén ese archivo privado y asociado al volumen data. Usa docker compose stop para detener y sh setup.sh para reiniciar. No elimines el volumen si quieres conservar registros.

## Uso y comprobación

1. Elige una hoja, indica el correo y el punto, y responde los campos que correspondan. Puedes saltar entre secciones. Cambiar de hoja descarta el trabajo sin enviar.
2. En la última sección usa Guardar registro. Elige Registrar otro punto para reutilizar el correo o Finalizar para limpiarlo.
3. Guarda otro punto y busca el correo en Administración. Deberás ver dos registros diferentes con sus fechas UTC. Abre cada uno para consultar las respuestas por sección.

El correo agrupa envíos y no autentica clientes. El formulario público no permite leer registros. No hay autoguardado. Las firmas se capturan como texto y no constituyen firma digital.

## Correspondencia con el libro

Cada registro conserva la hoja y las respuestas por coordenada de celda. El formulario de cartera reúne los siete bloques de colaboradores. Cada descriptivo incluye sus catorce secciones. Las celdas con referencias rotas se capturan manualmente. Clave y Meta son etiquetas auxiliares para columnas sin título del bloque KPI. El código y el índice de nivel y las sumas porcentuales se muestran durante la captura. Introduce porcentajes en escala de 0 a 100.

Para regenerar forms.json desde la misma edición del Excel puedes usar Python con openpyxl y ejecutar python extract.py archivo.xlsx > forms.json. No reemplaces el esquema con una versión de coordenadas distintas sin migrar los registros anteriores.
