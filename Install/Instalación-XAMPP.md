# Instalación de XAMPP en Windows

## ¿Qué es XAMPP?

XAMPP es un paquete de software libre que incluye Apache (servidor web), MariaDB/MySQL (base de datos), PHP y Perl. Está diseñado para facilitar la instalación de un entorno de desarrollo local en tu equipo.

## Requisitos previos

- Windows 10 o Windows 11.
- Permisos de administrador para ejecutar el instalador.
- Cortafuegos/antivirus que permitan Apache y MySQL (podrás aceptar permisos durante la instalación).

## Descargar XAMPP

Descarga el instalador para Windows desde Apache Friends: https://www.apachefriends.org/es/index.html

## Instalación paso a paso

1. Descarga el instalador y ejecútalo como administrador (clic derecho → "Ejecutar como administrador").
2. Si aparece una advertencia de Control de cuentas de usuario (UAC), acepta para continuar.
3. En el instalador, selecciona los componentes que necesites (recomendado: Apache, MySQL/MariaDB, PHP y phpMyAdmin).
4. Elige la carpeta de instalación (por defecto `C:\xampp`).
5. Durante la instalación puede ofrecerse instalar Bitnami para XAMPP; no es necesario para desarrollo local, puedes desmarcarlo.
6. Finaliza la instalación y abre el `XAMPP Control Panel`.
7. En el `Control Panel` pulsa `Start` en `Apache` y `MySQL` (o `MariaDB`). Acepta las posibles peticiones del cortafuegos para permitir conexiones.
8. Abre el navegador y prueba `http://localhost` para verificar que Apache funciona. Accede a `http://localhost/phpmyadmin` para comprobar MySQL/phpMyAdmin.
9. Coloca tus proyectos en la carpeta `C:\xampp\htdocs\` (por ejemplo `C:\xampp\htdocs\mi-proyecto`) y accede desde `http://localhost/mi-proyecto`.

## Consejos y resolución de problemas

- Si Apache no arranca, es probable que el puerto 80 o 443 esté ocupado (por IIS, Skype, o servicios de VPN). Cambia el puerto en la configuración de Apache o detén el servicio que lo ocupa.
- Revisa los logs en `C:\xampp\apache\logs\error.log` y `C:\xampp\mysql\data\mysql_error.log` para más detalles.
- Ejecuta el `Control Panel` como administrador si encuentras problemas de permisos.
- Recuerda que XAMPP está pensado para desarrollo local; no es seguro para entornos de producción sin configuraciones adicionales.

## Desinstalación

1. Detén `Apache` y `MySQL` desde el `XAMPP Control Panel`.
2. Ejecuta el desinstalador (si existe) o elimina la carpeta `C:\xampp` después de detener los servicios.
3. Elimina accesos directos y entradas que el instalador haya creado.
