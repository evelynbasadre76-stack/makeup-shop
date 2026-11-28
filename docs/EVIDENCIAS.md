# Lista de evidencias para el PDF del proyecto

Guarda las capturas en `docs/capturas/` y pégalas en el documento PDF.

| # | Evidencia | Cómo obtenerla |
|---|---|---|
| 1 | Instancia EC2 *running* (Ubuntu 24.04, t3.small, gp3) | Consola EC2 |
| 2 | Security Group (22 solo tu IP, 80, 443; sin 3306) | EC2 > Security Groups > Inbound rules |
| 3 | Elastic IP asociada | EC2 > Elastic IPs |
| 4 | Servidor web funcionando | `systemctl status apache2` |
| 5 | Resolución DNS | `nslookup tuproyecto.duckdns.org` |
| 6 | Certificado HTTPS válido (candado) y redirección | Navegador + `curl -I http://...` |
| 7 | Login y dashboard | URL pública |
| 8 | CRUD de dos entidades relacionadas (productos y categorías) | URL pública |
| 9 | Búsqueda y paginación | Listado de productos |
| 10 | Roles (vendedor sin acceso a reportes → 403) | URL pública |
| 11 | Base de datos con datos | `SHOW TABLES;` y `SELECT * FROM productos LIMIT 5;` |
| 12 | Backup en S3 y restauración probada | `backup.sh`, consola S3, `restore.sh` |
| 13 | Alarma de CloudWatch | Consola CloudWatch |
| 14 | Logs de acceso y error | `/var/log/apache2/` y `storage/logs/` |
| 15 | SSH con clave, usuario no root, sin contraseña | `grep -E "PasswordAuthentication|PermitRootLogin" /etc/ssh/sshd_config` |
| 16 | Video de 3 a 5 minutos en la URL pública | Grabación de pantalla |

Contenido del PDF: portada (integrantes, URL, repositorio) · arquitectura (`docs/ARQUITECTURA.md`) · requisitos y evidencias · ER y diccionario · manual de usuario · RPO/RTO y pruebas.
